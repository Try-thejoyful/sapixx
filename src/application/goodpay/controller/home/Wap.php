<?php
/**
 * 商家扫码支付
 */
namespace app\goodpay\controller\home;
use app\common\controller\Official;
use app\goodpay\model\GoodpayAdvert;
use app\goodpay\model\GoodpayBill;
use app\goodpay\model\GoodpayStore;
use app\common\facade\WechatPay;
use app\common\facade\WechatMp;

class Wap extends Official{

    /**
     * @return \think\response\Json|\think\response\View
     * 跳转到收银台支付页面
     */
    public function index(){
        $mchid = $this->request->param('mchid/d');
        if (empty($mchid)) {
            return json(['code' => 200, 'return_code' => 'FAIL', 'msg' => '商户号不能为空']);
        }
        //查询入驻的商户号
        $where['member_miniapp_id'] = $this->member_miniapp_id;
        $where['status']            = 0;
        $where['is_pass']           = 2;
        $where['mchid']             = $mchid;
        $info                       = GoodpayStore::where($where)->find();
        if (empty($info)) {
            return json(['code' => 200, 'return_code' => 'FAIL', 'msg' => '商户号未开通']);
        }
        $view['advert']             = GoodpayAdvert::where(['member_miniapp_id' => $this->member_miniapp_id,'member_id' => $info['member_id']])->find();
        $view['info']              = $info;
        $view['title']             = $this->miniapp['appname'];
        $view['member_miniapp_id'] = $this->member_miniapp_id;
        $view['weconfig']          = WechatMp::jsApiList($this->member_miniapp_id, ['hideAllNonBaseMenuItem',"getNetworkType",'chooseWXPay']);
        return view()->assign($view);

    }

    /**
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * 生成支付订单
     */
    public function pay(){
        $mchid      = $this->request->param('mchid/d');
        $total_fee  = $this->request->param('total_fee/s');
        if (empty($mchid) || empty($total_fee)) {
            return json(['code' => 200,'return_code' => 'FAIL','msg' => '验证失败']);
        }
        //查询入驻的商户号
        $where['member_miniapp_id'] = $this->member_miniapp_id;
        $where['status']            = 0;
        $where['is_pass']           = 2;
        $where['mchid']             = $mchid;
        $info = GoodpayStore::where($where)->field('id,mchid')->find();
        if (empty($info)) {
            return json(['code'=>200,'return_code'=>'FAIL','msg' => '商户号未开通']);
        }
        //订单号
        $order_no              = 'QRCODE-'.$info->id.'-'.order_no();
        $unorder['mchid']      = $info->mchid;
        $unorder['openid']     = $this->user->official_uid;
        $unorder['miniapp_id'] = $this->member_miniapp_id;
        $unorder['name']       = '商户支付';
        $unorder['order_no']   = $order_no;
        $unorder['notify_url'] = api(1, 'goodpay/notify/index', $this->member_miniapp_id);
        $unorder['total_fee']  = $total_fee * 100;
        $ispay                 = WechatPay::orderPay($unorder,true);
        if ($ispay['code'] == 0) {
            return json(['code'=>200,'return_code'=>'FAIL','msg' => $ispay['msg']]);
        }
        GoodpayBill::addOrder(["member_miniapp_id" => $this->member_miniapp_id,"store_id" => $info->id,"mchid" => $info->mchid,"order_id" => $order_no,"total_fee" => $total_fee]);
        return json(['code'=>200,'return_code'=>'SUCCESS','msg'=>'成功','data' => $ispay['data']]);
    }
}