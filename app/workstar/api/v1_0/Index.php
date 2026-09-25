<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @api 公用接口
 */
namespace app\workstar\api\v1_0;
use base\ApiController;
use base\model\SystemUser;
use app\workstar\model\WorkstarGuest;
use app\workstar\extra\HttpPrintClient;
use app\workstar\model\WorkstarCode;
use app\workstar\model\WorkstarConfig;
use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarItems;
use app\workstar\model\WorkstarMethod;
use app\workstar\model\WorkstarTask;
use util\Dir;

class Index extends ApiController{

    //访问控制
    protected $middlewares = ['app\workstar\middleware\Engineer' => ['only' => ['bindUser','print']]];
    protected $acl         = ['bindUser','print'];
    //请求类型
    protected $method      = ['print' => 'post'];

    //服务方式
    public function method(){
        $rel = WorkstarMethod::apps()->where(['is_delete' => 0])->order('sort desc,id desc')->select();
        return enjson(200,$rel);
    }   

    //服务项目
    public function items(){
        $rel = WorkstarItems::apps()->where(['is_delete' => 0])->order('sort desc,id desc')->select();
        return enjson(200,$rel);
    }

   //未绑定用户列表
    public function bindUser(){
        $keyword = $this->request->param('keyword/s','');
        $rel = SystemUser::apps()
            ->withSearch(['keyword'],['keyword' => $keyword])
            ->whereNotIn('id',WorkstarGuest::apps()->column('uid'))
            ->field('id,nickname,face,phone')
            ->order('id desc') ->page($this->page,10)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    //一物一码
    public function print(){
        $code = $this->request->param('code/s');
        if(empty($code)){
            return enjson(200,'一物一码未找到');
        }
        $appname  = $this->request->app?$this->request->app->appname:'storage';
        $apps_id  = $this->request->apps?DS.idcode($this->request->apps->id,false):'';
        $rootpath = PATH_RES.$appname.$apps_id.DS.'qrcode'.DS;
        if(!Dir::mkDirs($rootpath)){
            return enjson(200,'一物一码创建失败');
        }
        $filename = md5($code).'.jpg';
        $filepath = $rootpath.$filename;
        $response = app('wechat')->data(['page' =>'packageIndex/jump','scene' => $code])->postJson('wxa/getwxacodeunlimit');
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
        unlink($filepath);
        return enjson(200,$res->msg??'打印失败');
    }

    //用户扫码
    public function scan(){
        $code = $this->request->param('code/s');
        if(empty($code)){
            return enjson(303,'产品码为空',['url' => '/tab/index']);
        }
        $engineer    = WorkstarEngineer::apps()->where(['is_delete' => 0])->uid()->find();
        $is_engineer = empty($engineer) ? false : true;
        $task = WorkstarTask::apps()->where([['code','=',$code],['type','<=',2]])->order('id desc')->find();
        if(empty($task)){
            $code = WorkstarCode::apps()->where(['code' => $code])->find();
            if($code){
                if($is_engineer){
                    return enjson(200,['url' => '/packageService/guest/saleDetail?sale_id='.$code->sale_id]);
                }
                return enjson(200,['url' => '/packageCreate/qrcodeCreate?sale_id='.$code->sale_id]);
            }else{
                return enjson(303,'产品码为空',['url' => '/tab/index']);
            }
        }
        if($is_engineer){
            return enjson(200,['url' => '/packageService/task/detail?id='.$task->id]);
        }
        return enjson(200,['url' => '/packageUser/task/detail?id='.$task->id]);
    }
}