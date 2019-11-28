<?php
/**
 * 调用到公众号直接唤起支付
 */
namespace app\goodpay\controller\home;
use app\common\controller\Official;
use app\goodpay\model\GoodpayBill;
use app\goodpay\model\GoodpayStore;
use app\common\facade\WechatPay;
use app\common\facade\WechatMp;

class Index extends Official{

    /**
     * @return \think\response\Json|\think\response\View
     * 跳转到支付页面
     */
    public function index(){
        $parms = [
            'mchid'        => $this->request->param('mchid/d'),
            'total_fee'    => $this->request->param('total_fee/s'),
            'notify_url'   => $this->request->param('notify_url/s',''),
            'redirect_url' => $this->request->param('redirect_url/s',''),
            'order_no'     => $this->request->param('order_no/s'),
            'name'         => $this->request->param('name/s'),
        ];
        $validate = $this->validate($parms,'Index.dopay');
        if (true !== $validate) {
            return json(['code' => 200,'return_code' => 'FAIL','msg' => $validate]);
        }
        $view['info']              = $parms;
        $view['title']             = '公众号支付';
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
        $parms = [
            'mchid'        => $this->request->param('mchid/d'),
            'total_fee'    => $this->request->param('total_fee/s'),
            'notify_url'   => $this->request->param('notify_url/s', ''),
            'redirect_url' => $this->request->param('redirect_url/s', ''),
            'order_no'     => $this->request->param('order_no/s'),
            'name'         => $this->request->param('name/s'),
        ];
        $validate = $this->validate($parms,'Index.dopay');
        if (true !== $validate) {
            return json(['code' => 200,'return_code' => 'FAIL','msg' => $validate]);
        }
        //查询入驻的商户号
        $where['member_miniapp_id'] = $this->member_miniapp_id;
        $where['status']            = 0;
        $where['is_pass']           = 2;
        if($parms['mchid'] == '404'){
            $where['is_default'] = 1;
        }else{
            $where['mchid']      = $parms['mchid'];
        }
        $info = GoodpayStore::where($where)->field('id,mchid')->find();
        if (empty($info)) {
            return json(['code'=>200,'return_code'=>'FAIL','msg' => '商户号未开通']);
        }
        $rel = GoodpayBill::where(['store_id'=>$info->id,'out_trade_no' => $parms['order_no'],'is_success' => 1])->find();
        if(!empty($rel)) {
            return json(['code'=>200,'return_code'=>'FAIL','msg' => '单号['.$parms['order_no'].']重复']);
        }
        //订单号
        $order_no              = 'GDPAY-' . $info->id . '-' . order_no();
        $unorder['mchid']      = $info->mchid;
        $unorder['openid']     = $this->user->official_uid;
        $unorder['miniapp_id'] = $this->member_miniapp_id;
        $unorder['name']       = $parms['name'];
        $unorder['order_no']   = $order_no;
        $unorder['notify_url'] = api(1, 'goodpay/notify/index', $this->member_miniapp_id);
        $unorder['total_fee']  = $parms['total_fee'];
        $ispay                 = WechatPay::orderPay($unorder,true);
        if ($ispay['code'] == 0) {
            return json(['code'=>200,'return_code'=>'FAIL','msg' => $ispay['msg']]);
        }
        GoodpayBill::addOrder(["member_miniapp_id" => $this->member_miniapp_id,"store_id" => $info->id,"mchid" => $info->mchid,"order_id" => $order_no,"total_fee" => $parms['total_fee'],"out_trade_no" => $parms['order_no'],"notify_url" => $parms['notify_url']]);
        return json(['code'=>200,'return_code'=>'SUCCESS','msg'=>'成功','data' => $ispay['data']]);
    }
}