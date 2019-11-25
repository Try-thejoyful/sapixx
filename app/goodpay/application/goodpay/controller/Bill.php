<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 商户管理
 */
namespace app\goodpay\controller;
use app\common\controller\Manage;
use app\common\facade\WechatPay;
use app\goodpay\model\GoodpayBill;
use app\goodpay\model\GoodpayStore;
use think\helper\Time;

class Bill extends Manage{


    /**
     * 账单管理
     * @return void
     */
    public function index(){
        $condition   = [];
        $condition[] = ['member_miniapp_id', '=', $this->member_miniapp_id];
        $store_id    = $this->request->param('store_id/d',0);
        $store_name  = $this->request->param('store_name');
        if($store_id){
            $condition[] = ['store_id','=',$store_id];
        }
        $state    = $this->request->param('state/d',0);
        if($state){
            $condition[] = $state == 1 ? ['is_success','=',0] : $condition[] = ['is_notify','=',0];
        }
        $time = $this->request->param('time/d',0);
        if($time){
            switch ($time) {
                case 2:
                    list($start, $end) = Time::yesterday();
                    break;
                case 30:
                    list($start, $end) = Time::month();
                    break;
                case 60:
                    list($start, $end) = Time::lastMonth();
                    break;
                default:
                    list($start, $end) = Time::today();
                    break;
            }
            $condition[] = ['update_time','>=',$start];
            $condition[] = ['update_time','<=',$end];
        }
        $starttime = $this->request->param('starttime/s');
        $endtime   = $this->request->param('endtime/s');
        if($starttime){
            $condition[] = ['update_time','>=',strtotime($starttime)];
        }
        if($endtime){
            $condition[] = ['update_time','<=',strtotime($endtime)];
        }
        //查询我的商户号
        if($this->user->parent_id){
            $store = GoodpayStore::where(['member_miniapp_id'=> $this->member_miniapp_id,'member_id' => $this->user->id])->field('id')->select()->toArray();
            $store_ids = array_column($store,'id');
            $condition[] = ['store_id','in',$store_ids];
        }
        $view['list']       = GoodpayBill::where($condition)->order('update_time desc')->paginate(20,false,['query' => ['store_id' => $store_id, 'store_name' => $store_name,'state' => $state,'time' => $time, 'starttime' => $starttime, 'endtime' => $endtime]]);
        $view['sum']        = GoodpayBill::where($condition)->where(['is_success' => 1])->sum('total_fee');
        $view['count']      = GoodpayBill::where($condition)->count();
        $view['success']    = GoodpayBill::where($condition)->where(['is_success' => 1])->count();
        $view['notify']     = GoodpayBill::where($condition)->where(['is_notify' => 0])->count();
        $view['time']       = $time;
        $view['starttime']  = $starttime;
        $view['endtime']    = $endtime;
        $view['store_id']   = $store_id;
        $view['state']      = $state;
        $view['store_name'] = $store_name;
        return view()->assign($view);
    }


    /**
     * 删除订单
     * @return void
     */
    public function delete(){
        $result  = GoodpayBill::where(['id' => $this->request->param('id/d',0)])->delete();
        if($result){
            return enjson(200,'操作成功');
        }else{
            return enjson(0,'操作失败');
        }
    }

    /**
     * 重新发送通知
     * @return void
     */
    public function end(){
        $info = GoodpayBill::where(['id' => $this->request->param('id/d',0)])->find();
        if($info){
            $ispay = WechatPay::doPay($this->member_miniapp_id,false,$info->mchid)->order->queryByOutTradeNumber($info->order_id);
            if ($ispay['return_code'] === 'SUCCESS') {
                if ($ispay['result_code'] === 'SUCCESS') {
                    if ($ispay['trade_state'] === 'SUCCESS'){
                        $ispay['id']           = $info->id;
                        $ispay['order_id']     = $info->order_id;
                        $ispay['out_trade_no'] = $info->out_trade_no;
                        $ispay['notify_url']   = $info->notify_url;
                        $ispay['secret']       = $info->store->secret;
                        if(empty($info->notify_url)){
                            $info->is_notify = 1;
                            $info->save();
                            return enjson(200,'操作成功');
                        }
                        $result = GoodpayBill::send($ispay);
                        if($result){
                            return enjson(200,'操作成功');
                        }
                    }
                }
            }
        }
        return enjson(0,'操作失败');
    }

    /**
     * 查看订单是否付款
     * @return void
     */
    public function isPay(){
        $info = GoodpayBill::where(['id' => $this->request->param('id/d',0)])->find();
        if($info){
            $ispay = WechatPay::doPay($this->member_miniapp_id,false,$info->mchid)->order->queryByOutTradeNumber($info->order_id);
            if ($ispay['return_code'] === 'SUCCESS') {
                if ($ispay['result_code'] === 'SUCCESS') {
                    if ($ispay['trade_state'] === 'SUCCESS'){
                        $info->is_success     = 1;
                        $info->update_time    = strtotime($ispay['time_end']);
                        $info->transaction_id = $ispay['transaction_id'];
                        $info->save();
                        return enjson(200,'已付款');
                    }
                }
            }
        }
        return enjson(0,'未付款');
    }
}