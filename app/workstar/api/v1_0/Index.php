<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @api 企业名片
 */
namespace app\workstar\api\v1;
use app\common\Api;
use app\common\model\SystemUser;
use app\workstar\extra\HttpPrintClient;
use app\workstar\extra\Water;
use app\workstar\model\WorkstarCompany;
use app\workstar\model\WorkstarConfig;
use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarGuest;
use app\workstar\model\WorkstarItems;
use app\workstar\model\WorkstarMethod;
use app\workstar\model\WorkstarSale;
use app\workstar\model\WorkstarTask;

class Index extends Api{

    protected $middleware = ['apiAuth'];

    /**
     * 读取用户身份
     */
    public function isEngineer(){
        $rel = WorkstarEngineer::with(['user' => function($query) {
            $query->field('id,phone_uid,face,nickname')->hidden(['id']);
        }])->app()->uid()->hidden(['member_miniapp_id'])->append(['leveltext'])->field('id,uid,title,level,create_time,about,star,occupation')->find();
        return enjson(empty($rel) ? 204 : 200,$rel);
    }

     /**
     * 服务项目
     **/
    public function items(){
        app('api')->apiSign();
        $rel = WorkstarItems::app()->field('id,price,title')->order('sort desc,id desc')->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    /**
     * 打印
     **/
    public function print(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        $param['code'] = $this->request->param('code/s');
        if(empty($param['code'])){
            return enjson(403,'未找到产品码');
        }
        app('api')->apiSign($param);
        $filepath = PATH_RES.$this->request->weapp->id.DS.'qrcode'.DS;
        $filename = $param['code'];
        if(IS_DEBUG){
            $response = app('wechat')->app()->app_code->getQrCode('packageIndex/jump?'.http_build_query(['code' =>  $param['code']]));
        }else{
            $response = app('wechat')->app()->app_code->getUnlimit(http_build_query(['code' =>  $param['code']]),['page' => 'packageIndex/jump']);
        }
        if ($response instanceof \EasyWeChat\Kernel\Http\StreamResponse) {
            $name = $response->saveAs($filepath,$filename);
        }else{
            return enjson(403,'产品码创建失败');
        }
        $config = WorkstarConfig::app()->find();
        if($config){
            if($config->select == 3){
                $printer = $config->printer;
            }else{
                $printer = config('config')['printer'][$config->select];
            }
            $res = HttpPrintClient::prints($name,$filepath,$config->apiKey,$config->memberCode,$config->deviceNo,$printer,$config->select);
        }
        unlink($filepath.$name);
        return enjson($res->code == 0 ?200:403,$res->msg);
    }

    /**
     * 水印
     **/
    public function setWater(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        $param['url'] = $this->request->param('url/s');
        app('api')->apiSign($param);
        Water::setWater($param['url']);
        return enjson(200);
    }

    /**
     * 服务方式
     **/
    public function method(){
        app('api')->apiSign();
        $rel = WorkstarMethod::app()->field('id,title')->order('sort desc,id desc')->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }   

     /**
     * 产品分类
     * type = 5 工单完结
     * type = 4 待评价
     * pay_type = 1线上 2现金 3欠款
     * keep: 0 初始(正常走完的工单) 1 记账 2 免单 3记账有支付了
     * 
     * 员工 pay_type = 1  type = 3 进入审单页
     * 员工 type < 3  进入工单池
     * 客户 type < 5  进入我的工单页
     **/
    public function scan(){
        $code = $this->request->param('code/s');
        app('api')->apiSign(['code' => $code]);
        //判断是否工程师
        $engineer = WorkstarEngineer::where(['uid' => $this->request->user->id])->find();
        $is_engineer = $engineer ? true : false;
        //工单判断
        $task = WorkstarTask::app()->where(['code' => $code])->order('id desc')->find();
        if(!$task){
            return enjson(303,'未找到产品',['url' => '/tab/ask']);
        }
        /**
         * 0 工单池(未接的工单\需要派的单\工程师未完成的单)
         * 1 审单(工程师已经完成的单\需要审核[1 记账 2 免单 3记账后支持])
         * 2 会员(会员查看自己的工单都是这个])
         */
        $url = [
            '/packageService/dispatch/detail'.'?order_no='.$task->order_no,
            '/packageService/verify/detail'.'?order_no='.$task->order_no,
            '/packageUser/task/detail'.'?order_no='.$task->order_no
        ];
        if($task->type <= 5){
            if($task){
                if($is_engineer){
                    if($task->engineer_id == 0 || $task->engineer_id == $this->request->user->id){
                        return enjson(200,['url' => $url[0]]); //进入
                    }else{
                        /**
                         * $engineer->level == 2 必须是审单员
                         * $task->pay_type == 3  欠款
                         * ($task->pay_type == 1 && $task->type == 3)  线上支付一直未支付
                         */
                        if($engineer->level == 2 && ($task->pay_type == 3 || ($task->pay_type == 1 && $task->type == 3))){
                            return enjson(200,['url' => $url[1]]);
                        }
                        return enjson(200,['url' => $url[0]]);  //任何工程师扫码都进入工单池页面
                    }
                }else{
                    return enjson(200,['url' => $url[2]]); //用户进入的工单详情
                }
            }
        }
        $sale = WorkstarSale::app()->where(['code' => $code])->find();
        if($sale){
            if($is_engineer){
                return enjson(200,['url' => '/packageService/guest/saleDetail?sale_id='.$sale->id]); //服务台客户产品详情页
            }else{
                return enjson(200,['url' => '/packageUser/product/detail?sale_id='.$sale->id]); //进入产品详情页
            }
        }else{
            return enjson(200,['url' => $is_engineer ? $url[0] : $url[2]]);
        }
    }

    /**
     * 未绑定用户列表
     **/
    public function unBingUser(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'无权限管理客户'); 
        }
        $param['page']    = $this->request->param('page/d',1);
        $param['keyword'] = $this->request->param('keyword');
        app('api')->apiSign($param);
        $rel = SystemUser::app()->withSearch(['title'],['title' => $param['keyword']])->field('id,nickname,face,phone_uid')->whereNotIn('id',WorkstarGuest::app()->column('uid'))->order('id desc') ->page($this->page,10)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }
}