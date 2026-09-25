<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @api  支付通知
 */
namespace app\workstar\api\service;
use base\ApiController;
use app\workstar\model\WorkstarProcess;
use app\workstar\model\WorkstarTask;
use EasyWeChat\Pay\Message;

class Task extends ApiController{
    
    /**
     * 服务商统一回调通知
     * @return void
     */
    public function index(){
        try {
            $server = app('wepay')->new()->getServer();
            $server->with(function(Message $message){
                $transaction_id = $message['transaction_id'];
                $out_trade_no   = $message['out_trade_no'];
                $response = app('wepay')->remove(['appid'])->postJson('v3/pay/transactions/id/'.$transaction_id,false);
                if ($response->isSuccessful()) {
                    $rel = WorkstarTask::where(['order_no'=> $out_trade_no,'type' => 2])->find();
                    if($rel){
                        $rel->transaction_id = $response['transaction_id'];
                        $rel->wepay_time	 = $response['success_time'];
                        $rel->type           = 3;
                        $rel->pay_type       = 1;
                        $rel->save();
                        WorkstarProcess::create(['apps_id' => $this->request->apps->id,'task_id' => $rel->id,'engineer_id' => 0,'remarks' => '客户线上支付工单费']);
                        return 'SUCCESS';
                    }
                    return 'SUCCESS';
                }
                return 'FAIL';
            });
            $response = $server->serve();
            return $response->getBody();
        } catch (\Exception $e) {
            return abort(404,$e->getMessage());
        }
    }
}