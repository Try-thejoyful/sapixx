<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 产品管理
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarConfig;
use app\workstar\model\WorkstarSale;
use app\workstar\model\WorkstarTask;
use app\workstar\model\WorkstarCode;
use app\workstar\model\WorkstarProduct;
use app\workstar\extra\HttpPrintClient;
use util\Dir;

class Sale extends Common
{
    protected $method = ['create' => 'post','update'=>'post','print' => 'post'];

    //保存
    public function create()
    {
        $data = [
            'apps_id'     => $this->request->apps->id,
            'guest_id'    => $this->request->param('guest_id/d'),
            'product_id'  => $this->request->param('product_id/d'),
            'sale_date'   => $this->request->param('sale_date/s'),
            'exp_date'    => $this->request->param('exp_date/s'),
            'title'       => $this->request->param('title/s'),
            'model'       => $this->request->param('model/s'),
            'note'        => $this->request->param('note/s'),
        ];
        $this->validate($data, 'Product.sale');
        $data['sale_date'] = strtotime($data['sale_date']);
        $data['exp_date']  = strtotime($data['exp_date']);
        $product = WorkstarProduct::apps()->where(['id' => $data['product_id']])->find();
        if ($product->isEmpty()) {
            return enjson(0, '产品不存在');
        }
        $data['category_id'] = $product->category_id;
        $data['brand_id']    = $product->brand_id;
        WorkstarSale::create($data);
        return enjson(200,['url' => (string)url('sale/index')]);
    }

    //保存
    public function update()
    {
        $data = [
            'id'        => $this->request->param('id/d'),
            'sale_date' => $this->request->param('sale_date/s'),
            'exp_date'  => $this->request->param('exp_date/s'),
            'title'     => $this->request->param('title/s'),
            'model'     => $this->request->param('model/s'),
            'note'      => $this->request->param('note/s')
        ];
        $this->validate($data, 'Product.update');
        $data['sale_date'] = strtotime($data['sale_date']);
        $data['exp_date']  = strtotime($data['exp_date']);
        WorkstarSale::apps()->where(['id' => $data['id']])->update($data);
        return enjson();
    }

    //列表
    public function index()
    {
        $keyword  = $this->request->param('keyword/s');
        $guest_id = $this->request->param('guest_id/d', 0);
        $condition   = [];
        if ($guest_id) {
            $condition[] = ['guest_id','=',$guest_id];
        }
        $view['lists']  = WorkstarSale::apps()->where($condition)->withSearch(['title'], ['title' => $keyword])->order('id desc')->paginate($this->pages);
        return view()->assign($view);
    }

    //添加
    public function add()
    {
        $this->bread([['name' =>'客户产品'],['name' =>'产品编辑']]);
        return view();
    }

    //修改
    public function edit(int $id = 0)
    {
        $view['info'] = WorkstarSale::apps()->where(['id' => $id])->find();
        return view()->assign($view);
    }

    //删除
    public function delete(int $id)
    {
        $rel = WorkstarTask::where(['sale_id' => $id])->find();
        if ($rel) {
            return enjson(403, '已产生工单记录,禁止删除');
        }
        WorkstarSale::apps()->where(['id' => $id])->delete();
        WorkstarCode::apps()->where(['sale_id' => $id])->delete();
        return enjson();
    }

    //二维码打印
    public function print(int $id)
    {
        $rel = WorkstarSale::where(['id' => $id])->find();
        if(empty($rel)){
            return enjson(403,'一物一码未找到');
        }
        $client = app('configs')->client('wechatapp');
        if(empty($client)){
            return enjson(403,'未配置小程序信息');
        }
        $this->request->client = $client; //把客户端信息传值给请求参数,用于微信包调用
        //开始建立目录和文件信息
        $appname  = $this->request->app?$this->request->app->appname:'storage';
        $apps_id  = $this->request->apps?DS.idcode($this->request->apps->id,false):'';
        $rootpath = PATH_RES.$appname.$apps_id.DS.'qrcode'.DS;
        if(!Dir::mkDirs($rootpath)){
            return enjson(403,'一物一码创建失败');
        }
        $filename = md5($rel->code).'.jpg';
        $filepath = $rootpath.$filename;
        //开始调用微信接口请求小程序码
        $response = app('wechat')->data(['page' =>'packageIndex/jump','scene' => $rel->code])->postJson('wxa/getwxacodeunlimit');
        $response->saveAs($filepath);
        $config = WorkstarConfig::apps()->find();
        if($config){
            if($config->select == 3){
                $printer = $config->printer;
            }else{
                $printer = config('config')['printer'][$config->select];
            }
            $res = HttpPrintClient::prints($filename,$rootpath,$config->apiKey,$config->memberCode,$config->deviceNo,$printer,$config->select);
        }
        //删除生成的图片减少垃圾信息
        unlink($filepath);
    return enjson(202,$res->msg?($res->msg=='正常'?'成功(Success)':$res->msg):'打印失败');
    }
}