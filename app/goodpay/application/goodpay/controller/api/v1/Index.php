<?php
namespace app\goodpay\controller\api\v1;

use app\common\facade\WechatPay;
use app\goodpay\model\GoodpayBill;
use app\goodpay\model\GoodpayStore;
use think\Controller;

class Index extends Controller
{
    /**
     * @return \think\response\Json|void
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * 获取支付二维码
     */
    public function index(){
        $parms = [
            'mchid'        => $this->request->param('mchid/d'),
            'total_fee'    => $this->request->param('total_fee/s'),
            'notify_url'   => $this->request->param('notify_url/s', ''),
            'order_no'     => $this->request->param('order_no/s'),
            'name'         => $this->request->param('name/s'),
        ];
        $validate = $this->validate($parms,'Index.dopay_native');
        if (true !== $validate) {
            return json(['code' => 200,'return_code' => 'FAIL','msg' => $validate]);
        }
        //查询入驻的商户号
        $where['status']  = 0;
        $where['is_pass'] = 2;
        if($parms['mchid'] == '404'){
            $where['is_default'] = 1;
        } else {
            $where['mchid']      = $parms['mchid'];
        }
        $info = GoodpayStore::where($where)->field('id,mchid,member_miniapp_id')->find();
        if (empty($info)) {
            return json(['code'=>200,'return_code'=>'FAIL','msg' => '商户号未开通']);
        }
        $rel = GoodpayBill::where(['store_id'=>$info->id,'out_trade_no' => $parms['order_no'],'is_success' => 1])->find();
        if(!empty($rel)) {
            return json(['code'=>200,'return_code'=>'FAIL','msg' => '单号['.$parms['order_no'].']重复']);
        }
        //订单号
        $order_no = 'GDPAY-' . $info->id . '-' . order_no();
        $order    = [
            'trade_type'   => 'NATIVE',
            'mchid'       => $info->mchid,
            'total_fee'    => $parms['total_fee'],
            'name'         => $parms['name'],
            'order_no' => $order_no,
            'notify_url'   => api(1, 'goodpay/notify/index', $info['member_miniapp_id']),
            'miniapp_id'   => $info['member_miniapp_id'],
        ];
        $ispay   = WechatPay::orderPay($order,true);
        if ($ispay['code'] == 0) {
            return json(['code'=>200,'return_code'=>'FAIL','msg' => $ispay['msg']]);
        }
        GoodpayBill::addOrder(["member_miniapp_id" => $this->member_miniapp_id,"store_id" => $info->id,"mchid" => $info->mchid,"order_id" => $order_no,"total_fee" => $parms['total_fee'],"out_trade_no" => $parms['order_no'],"notify_url" => $parms['notify_url']]);
        return json(['code'=>200,'return_code'=>'SUCCESS','msg'=>'成功','data' => $ispay['data']]);
    }
}