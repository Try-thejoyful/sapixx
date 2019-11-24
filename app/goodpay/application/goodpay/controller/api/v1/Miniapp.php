<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 古德云支付小程序支付接口
 */
namespace app\goodpay\controller\api\v1;
use app\goodpay\controller\api\Base;
use app\goodpay\model\GoodpayBill;
use app\goodpay\model\GoodpayStore;
use app\common\facade\WechatProgram;
use app\common\facade\WechatPay;
use sign\Sign;

class Miniapp extends Base{

    /**
     * 发起微信支付
     * @return void
     */
    public function index(){
        if (request()->isPost()) {
            //认证表单
             $parms = [
                'mchid'      => $this->request->param('mchid/d'),
                'openid'     => $this->request->param('openid/s'),
                'name'       => $this->request->param('name/s'),
                'total_fee'  => $this->request->param('total_fee/s'),
                'note'       => $this->request->param('note/s',''),
                'notify_url' => $this->request->param('notify_url/s',''),
                'order_no'   => $this->request->param('order_no/s'),
                'publickey'  => $this->request->param('publickey/s'),
                'sign'       => $this->request->param('sign/s'),
            ];
            $validate = $this->validate($parms,'Miniapp.dopay');
            if (true !== $validate) {
                return json(['code' => 200,'return_code' => 'FAIL','msg' => $validate]);
            }
            //查询入驻的商户号
            $where['member_miniapp_id'] = $this->miniapp_id;
            $where['status']            = 0;
            $where['is_pass']           = 2;
            if($parms['mchid'] == '404'){
                $where['is_default'] = 1;
            }else{
                $where['mchid']      = $parms['mchid'];
            }
            $info = GoodpayStore::where($where)->field('id,mchid,secret')->find();
            if (empty($info)) {
                return json(['code'=>200,'return_code'=>'FAIL','msg' => '商户号未开通']);
            }
            //统一下单参数(和签名参数)
            $unorder = [
                'mchid'      => $parms['mchid'],
                'name'       => $parms['name'],
                'total_fee'  => $parms['total_fee'],
                'order_no'   => $parms['order_no'],
                'note'       => $parms['note'],
                'notify_url' => $parms['notify_url'],
                'publickey'  => $parms['publickey']
            ];
            $sign = Sign::makeSign($unorder,$parms['mchid'] == '404' ? 'goodpay' : $info->secret,'md5');
            if($parms['sign'] != $sign){
                return json(['code'=>200,'return_code'=>'FAIL','msg'=>'收银台签名错误']);
            }
            $rel = GoodpayBill::where(['store_id'=>$info->id,'out_trade_no' => $parms['order_no'],'is_success' => 1])->find();
            if(!empty($rel)) {
                return json(['code'=>200,'return_code'=>'FAIL','msg' => '单号['.$parms['order_no'].']重复']);
            }
            //订单号
            $order_no = 'GDPAY-'.$info->id.'-'.order_no();
            $unorder['mchid']      = $info->mchid;
            $unorder['notify_url'] = api(1,'goodpay/notify/index',$this->miniapp_id);
            $unorder['order_no']   = $order_no;
            $unorder['openid']     = $parms['openid'];
            $unorder['miniapp_id'] = $this->miniapp_id;
            $ispay = WechatPay::orderPay($unorder);
            if ($ispay['code'] == 0) {
                return json(['code'=>200,'return_code'=>'FAIL','msg' => $ispay['msg']]);
            }
            GoodpayBill::addOrder(['member_miniapp_id' =>$this->miniapp_id,"store_id" => $info->id,"mchid" => $info->mchid,"order_id" => $order_no,"total_fee" => $parms['total_fee']/100,"out_trade_no" => $parms['order_no'],"notify_url" => $parms['notify_url']]);
            return json(['code'=>200,'return_code'=>'SUCCESS','msg'=>'成功','data' => $ispay['data']]);
        }else{
            $this->error('访问API不存在');
        }
    }

    /**
     *  获取OPENID
     * @return void
     */
    public function openid(){
        if (request()->isPost()) {
            $code = trim(input('post.code','','htmlspecialchars'));
            if (empty($code)) {
                return json(['code'=>200,'return_code'=>'FAIL','msg'=>'Code认证失败,请返回重试']);
            }
            $rel = WechatProgram::isTypes($this->miniapp_id);
            if (empty($rel)) {
                return json(['code'=>200,'return_code'=>'FAIL','msg'=>'支付认证失败,请返回重试']);
            }
            $miniapp = $rel->auth->session($code);
            if(!empty($miniapp['errcode'])){
                return json(['code'=>200,'return_code'=>'FAIL','msg'=>'Token无效,请联系管理员']);
            }
            return json(['code'=>200,'return_code'=>'SUCCESS','msg'=>'付款ID成功','data' => ['openid' => $miniapp['openid']]]);
        }else{
            $this->error('访问API不存在');
        }
    }

    /**
     * 服务商微信支付
     * @param array $data 订单信息
     * @return void
     * @help 微信支付金额不能出现小数点以分为单位(要实际金额乘以100)
     */
    public function store(int $mchid){
        $where = [];
        $where['member_miniapp_id'] = $this->miniapp_id;
        $where['status']            = 0;
        if($mchid == '404'){
            $where['is_default']    = 1;
        }else{
            $where['mchid'] = $mchid;
        }
         $info = GoodpayStore::where($where)->find();
        if(empty($info)){
            return json(['code'=>200,'return_code'=>'FAIL','msg'=>'无接入商家,请先接入']);
        }
        return json(['code'=>200,'return_code'=>'SUCCESS','msg'=>'成功','data'=>['store_name' => $info->merchant_shortname]]);
    }
}