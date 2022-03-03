<?php
namespace app\workstar\api\v1;
use app\common\Api;
use app\workstar\model\WorkstarProcess;
use app\workstar\model\WorkstarTask;

class Notify extends Api {

    /**
     * 回调
     * @return void
     */
    public function index(){
        return app('wechat',['app' => $this->request->weapp->id])->notify(function($message,$fail){
            $rel = WorkstarTask::where(['order_no' => $message['out_trade_no']])->find();
            if (empty($rel)) {
                return true;
            }
            if ($message['result_code'] === 'SUCCESS'){
                if($message['result_code'] === 'SUCCESS'){
                    $ispay = app('wechat')->wepay()->order->queryByOutTradeNumber($rel->order_no);
                    if ($ispay['return_code'] === 'SUCCESS') {
                        if ($ispay['result_code'] === 'SUCCESS') {
                            if ($ispay['trade_state'] === 'SUCCESS'){
                                if($ispay['total_fee'] == $rel->price * 100){
                                    if($rel->type == 3){
                                        $rel->type = 4;
                                    }else if($rel->keep == 1){
                                        $rel->keep = 3;
                                    }
                                    $rel->transaction_id = $ispay['transaction_id'];;
                                    $rel->save();
                                    WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $rel->id,'engineer_id' => $rel->engineer_id,'remarks' => '用户线上已支付','create_time' => time()]);
                                }
                                return true;
                            }
                        }
                    }
                }
            }
            return $fail('通信失败,请稍后再通知我');
        });
    }
}