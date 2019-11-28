<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 古德云支付回调
 */
namespace app\goodpay\controller\api\v1;
use app\goodpay\controller\api\Base;
use app\goodpay\model\GoodpayBill;
use app\common\facade\WechatPay;
use filter\Filter;
use Exception;

class Notify extends Base{
    
    /**
     * 服务商统一回调通知
     * @return void
     */
    public function index(){
        try {
            $response = WechatPay::doPay($this->miniapp_id)->handlePaidNotify(function($message,$fail){
                $rel = GoodpayBill::where(['order_id' => Filter::filter_escape($message['out_trade_no']),'is_success' => 0])->find();
                if (empty($rel)) {
                    return true;
                }
                if ($message['result_code'] === 'SUCCESS') {
                    if($message['result_code'] === 'SUCCESS'){
                        $ispay = WechatPay::doPay($this->miniapp_id,false,$rel->mchid)->order->queryByOutTradeNumber($rel->order_id);
                        if ($ispay['return_code'] === 'SUCCESS') {
                            if ($ispay['result_code'] === 'SUCCESS') {
                                if ($ispay['trade_state'] === 'SUCCESS'){
                                    $rel->is_success     = 1;
                                    $rel->is_notify      = empty($rel->notify_url) ? 1 : 0;
                                    $rel->update_time    = strtotime($ispay['time_end']);
                                    $rel->transaction_id = $ispay['transaction_id'];
                                    $rel->save();
                                    if(empty($rel->notify_url)){
                                        return true;
                                    }
                                    $ispay['id']           = $rel->id;
                                    $ispay['order_id']     = $rel->order_id;
                                    $ispay['out_trade_no'] = $rel->out_trade_no;
                                    $ispay['notify_url']   = $rel->notify_url;
                                    $ispay['secret']       = $rel->store->secret;
                                    if(GoodpayBill::send($ispay)){
                                       return true;
                                    }
                                }
                            }
                        }
                    }
                }
                return $fail('通信失败,请稍后再通知我');
            });
            $response->send();
        }catch (Exception $e) {
            $this->error($e->getMessage());
        }
    }
}