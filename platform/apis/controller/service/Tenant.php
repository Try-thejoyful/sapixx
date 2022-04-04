<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 租户端服务通知
 */
namespace platform\apis\controller\service;
use base\ApiController;
use base\model\SystemTenantBill;
use base\model\SystemTenant;
use EasyWeChat\Pay\Message;

class Tenant extends ApiController{

    /**
     * 租户充值-微信通知
     * @return json
     */
    public function recharge(){
        try {
            $app = app('wepay')->client('admin')->new();
            $server = $app->getServer();
            $server->with(function(Message $message) use ($app){
                $api = $app->getClient();
                $transaction_id = $message['transaction_id'];
                $out_trade_no   = $message['out_trade_no'];
                $response = $api->get('v3/pay/transactions/id/'.$transaction_id.'?mchid='.$app->getMerchant()->getMerchantId());
                if ($response->isSuccessful()) {
                    $bill = SystemTenantBill::where(['order_sn' => $out_trade_no,'state' => 0])->find();
                    if($bill){
                        $bill->message        = '平台充值,微信openid:'.$message['payer']['openid'];
                        $bill->state          = 1;
                        $bill->transaction_id = $transaction_id;
                        $bill->money          = $message['amount']['total']/100;
                        $bill->save();
                        SystemTenant::moneyInc($bill->tenant_id,$bill->money);
                        return 'SUCCESS';
                    }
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