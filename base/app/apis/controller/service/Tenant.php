<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 租户端通知
 */
declare(strict_types=1);

namespace base\app\apis\controller\service;
use base\ApiController;
use base\model\SystemTenantBill;
use base\model\SystemTenant;
use EasyWeChat\Pay\Message;

class Tenant extends ApiController{

    /**
     * 租户Top-up-微信通知
     */
    public function recharge(){
        try {
            $app = app()->wepay->client('admin')->new();
            $server = $app->getServer();
            $server->with(function(Message $message) use ($app){
                $api = $app->getClient();
                $transaction_id = $message['transaction_id'];
                $out_trade_no   = $message['out_trade_no'];
                $response = $api->get('v3/pay/transactions/id/'.$transaction_id.'?mchid='.$app->getMerchant()->getMerchantId());
                if ($response->isSuccessful()) {
                    $bill = SystemTenantBill::where(['order_sn' => $out_trade_no,'state' => 0])->find();
                    if($bill){
                        $bill->message        = 'WeChat top-up, openid:'.$message['payer']['openid'];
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
            return abort(404,'Invalid request method: '.$e->getMessage());
        }
    }

    /**
     * Official Account/Mini Program-授权回调
     */
    public function redirect(){
        $type = $this->request->param('type/d',3);
        if($type != 1 && $type != 2){
            return abort(404,'App type to authorize was not found');
        }
        $auth_code = $this->request->param('auth_code/s');
        if(empty($auth_code)){
            return abort(404,'Failed to get auth code; please authorize again!');
        }
        $url = (string)url('tenant/wechat/getAuth',['type' => $type,'auth_code' => $auth_code]);
        $this->jump('Syncing authorization info, please wait',urldecode($url));
    }
}