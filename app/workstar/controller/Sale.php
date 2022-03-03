<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 产品管理
 */
namespace app\workstar\controller;
use app\common\facade\Qrcode;
use app\monkey\model\MonkeyUser;
use app\workstar\model\WorkstarConfig;
use app\workstar\model\WorkstarSale;
use app\workstar\model\WorkstarTask;
use app\workstar\model\WorkstarCategory;
use app\workstar\model\WorkstarBrand;
use app\workstar\model\WorkstarCode;
use app\workstar\model\WorkstarProduct;
use app\workstar\extra\HttpPrintClient;
use think\facade\Log;

class Sale extends Common
{
    /**
     * 列表
     */
    public function index()
    {
        $keyword  = $this->request->param('keyword/s');
        $guest_id = $this->request->param('guest_id/d', 0);
        $condition   = [];
        if ($guest_id) {
            $condition[] = ['guest_id','=',$guest_id];
        }
        $view['lists']   = WorkstarSale::apps()->where($condition)->withSearch(['title'], ['title' => $keyword])->order('id desc')->paginate($this->pages);
        return view()->assign($view);
    }


    /**
     * 一物一码
     */
    public function code()
    {
        $condition   = [];
        $types = $this->request->param('types/d');
        if ($types == 1) {
            $condition[] = ['sale_id','>',0];
        } elseif ($types == 2) {
            $condition[] = ['sale_id','=',0];
        }
        $view['lists']  = WorkstarCode::apps()->where($condition)->order('id desc')->paginate($this->pages);
        $view['types']  = $types;
        return view()->assign($view);
    }

    /**
     * 添加订单
     */
    public function edit(int $id = 0)
    {
        if (IS_POST) {
            $data = [
                'member_miniapp_id' => $this->request->weapp->id,
                'guest_id'          => $this->request->param('guest_id/d'),
                'product_id'        => $this->request->param('product_id/d'),
                'sale_date'         => $this->request->param('sale_date/s'),
                'exp_date'          => $this->request->param('exp_date/s'),
                'title'             => $this->request->param('title/s'),
                'model'             => $this->request->param('model/s'),
                'note'              => $this->request->param('note/s'),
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
            if ($id) {
                $result = WorkstarSale::apps()->where(['id' => $id])->update($data);
            } else {
                $result = WorkstarSale::create($data);
            }
            return enjson($result?200:0);
        } else {
            $view['info']     = WorkstarSale::apps()->where(['id' => $this->request->param('id/d')])->find();
            $view['category'] = WorkstarCategory::where(['member_miniapp_id' => $this->request->weapp->id])->field('id,title')->order('sort desc,id desc')->select()->toArray();
            $view['brand']    = WorkstarBrand::where(['member_miniapp_id' => $this->request->weapp->id])->field('id,title')->order('sort desc,id desc')->select()->toArray();
            return view()->assign($view);
        }
    }

    //删除
    public function delete(int $id)
    {
        $rel = WorkstarTask::where(['product_id' => $id])->find();
        if ($rel) {
            return enjson(403, '产品已有使用记录,禁止删除');
        }
        $result = WorkstarSale::apps()->where(['id' => $id])->delete();
        WorkstarCode::apps()->where(['sale_id' => $id])->delete();
        return enjson($result?200:0, '操作成功');
    }

    /**
        * 排序
        */
    public function sort()
    {
        if (IS_AJAX) {
            $data = [
                'sort' => $this->request->param('sort/d'),
                'id'   => $this->request->param('id/d'),
            ];
            $this->validate($data, 'ask.sort');
            $result = WorkstarProduct::update(['sort' => $data['sort'],'id' => $data['id']]);
            return enjson($result?200:0);
        }
    }

    /**
     * 锁定
     * @param integer $id 用户ID
     */
    public function islock(int $id)
    {
        if (IS_AJAX) {
            $result = WorkstarProduct::apps()->where(['id' => $id])->find();
            if ($result->is_delete == 1) {
                return false;
            }
            $result->is_lock = $result->is_lock ? 0 : 1;
            return enjson($result->save()?200:0);
        }
    }


    //二维码打印
    public function state()
    {
        $param = $this->request->only(['id','state','code']);
        switch ($param['state']) {
            case 1:
                $filepath = PATH_RES.$this->request->weapp->id.DS.'qrcode'.DS;
                $filename = $param['code'];
                if (IS_DEBUG) {
                    $response = app('wechat')->apps()->app_code->getQrCode('packageIndex/jump?'.http_build_query(['code' =>  $param['code']]));
                } else {
                    $response = app('wechat')->apps()->app_code->getUnlimit(http_build_query(['code' =>  $param['code']]), ['page' => 'packageIndex/jump']);
                }
                if ($response instanceof \EasyWeChat\Kernel\Http\StreamResponse) {
                    $name = $response->saveAs($filepath, $filename);
                } else {
                    return enjson(0, '产品码创建失败');
                }
                $config = WorkstarConfig::apps()->find();
                if ($config) {
                    if($config->select == 3){
                        $printer = $config->printer;
                    }else{
                        $printer = config('config')['printer'][$config->select];
                    }
                    $res = HttpPrintClient::prints($name,$filepath,$config->apiKey,$config->memberCode,$config->deviceNo,$printer,$config->select);
                }
                unlink($filepath.$name);
                if($res->code == 0){
                    return enjson(403,'成功打印');
                }else{
                    return enjson(0,$res->msg);
                }
                 break;
            case 2:
                $result = WorkstarCode::apps()->where(['id' => $param['id']])->where(['sale_id' => 0])->delete();
                return enjson($result?403:0);
                break;

        }
    }

    public function qrcode($list = [], $flag = false)
    {
        $prefix   = (string)time(); //字符串前缀
        $filename = 'res/'.$prefix . '.zip';
        $snKeys   = [];
        for ($i = 0; $i < (empty($list) ? 30 : count($list)); $i++) {
            if (!empty($list[$i]['code'])) {
                $uuid = $list[$i]['code'];
            } else {
                $uuid = order_no('WS');
                WorkstarCode::create(['member_miniapp_id' => $this->request->weapp->id,'code' => $uuid]);
            }
            $filepath = PATH_RES.$this->request->weapp->id.DS.'qrcode'.DS;
            $response = app('wechat')->apps()->app_code->getUnlimit(http_build_query(['code' => $uuid]), ['page' => 'pages/index/index']);
            if ($response instanceof \EasyWeChat\Kernel\Http\StreamResponse) {
                $name = $response->saveAs($filepath, $prefix.'-'.$uuid);
                $snKeys[count($snKeys)] = $name;
            }
        }
        $zip = new \ZipArchive();//新建zip对象
        //打开zip对象
        $dh = opendir(PATH_RES .$this->request->weapp->id.DS. 'qrcode');
        if ($zip->open($filename, \ZipArchive::CREATE) == true) {
            while (($file_name = readdir($dh)) !== false) {
                //将文件遍历填充
                if (strpos($file_name, $prefix) === 0) {
                    if ($file_name != "." && $file_name != "..") {//文件夹文件名字为'.'和‘..’，不要对他们进行操作
                        $zip->addFile(PATH_RES.$this->request->weapp->id.DS. 'qrcode'.DS. $file_name, basename($file_name));
                    }
                }
            }
        }
        $zip->close();
        //删除无用文件
        foreach ($snKeys as $file) {
            unlink(PATH_RES.$this->request->weapp->id.DS.'qrcode'.DS.$file);
        }
        if ($flag) {
            return enjson(202, ['url' => $this->request->domain().'/'.$filename]);
        }
        //文件下载
        Header("Content-type: application/octet-stream");
        Header("Accept-Ranges: bytes");
        Header("Accept-Length:".filesize($filename));
        header("Content-Type: application/zip");//zip格式的
        header("Content-Transfer-Encoding: binary"); //告诉浏览器，这是二进制文件
        header('Content-disposition: attachment; filename='.basename($filename));
        @readfile($filename);
        unlink($filename);
    }
}