<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 收款账单
 */
namespace app\goodpay\model;
use sign\Sign;
use think\Model;
use Yurun\Util\HttpRequest;

class GoodpayBill extends Model{
    
    protected $autoWriteTimestamp = true;
    protected $pk     = 'id';
    protected $table  = 'ai_goodpay_bill';

    
    public function store(){
        return $this->hasOne('GoodpayStore','id','store_id');
    }

    /**
     * 添加与编辑
     * @return void
     */
    public static function addOrder($param){
        $data['member_miniapp_id'] = $param['member_miniapp_id'];
        $data['store_id']          = $param['store_id'];
        $data['mchid']             = $param['mchid'];
        $data['total_fee']         = $param['total_fee'];
        if(!empty($param['out_trade_no'])){
            $data['out_trade_no']      = $param['out_trade_no'];
        }
        if(!empty($param['notify_url'])){
            $data['notify_url']        = $param['notify_url'];
        }
        $data['order_id']          = $param['order_id'];
        $data['create_time']       = time();
        $data['update_time']       = time();
        $data['is_success']        = 0;  
        return self::insert($data);
    }

    /**
     * @return bool
     * @throws \think\Exception
     * @throws \think\exception\PDOException
     * 发送通知
     */
    public static function send($param){
        //发送通知
        $args = [];
        $args['mchid']          = $param['sub_mch_id'];
        $args['goodpay_order']  = $param['order_id'];
        $args['out_trade_no']   = $param['out_trade_no'];
        $args['transaction_id'] = $param['transaction_id'];
        $args['cash_fee']       = $param['cash_fee'];
        $args['time_end']       = $param['time_end'];
        $args['nonce_str']      = Sign::getRandChar();
        $args['sign']           = Sign::makeSign($args,$param['secret'],'md5');
        $args['return_code']    = 'SUCCESS';
        //不参与签名
        $args['attach']         = $param['attach'];
        $args['state_desc']     = $param['trade_state_desc'];
        $http = HttpRequest::newSession();
        $response = $http->contentType('text/xml')->params(Sign::toXml($args))->post($param['notify_url']);
        $content = $response->body();
        if(strtoupper($content) === 'SUCCESS'){
            $data['is_notify'] = 1;
            return self::where(['id' => $param['id']])->update($data);
        }
        return;
    }
}