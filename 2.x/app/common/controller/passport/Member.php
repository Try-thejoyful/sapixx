<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 帐号管理
 */
namespace app\common\controller\passport;
use app\common\model\SystemMember;
use app\common\model\SystemMemberMiniapp;
use app\common\model\SystemMemberManage;
use app\common\model\SystemMemberBank;
use app\common\model\SystemMemberBill;
use app\common\model\SystemMemberRecharge;

class Member extends Common{

    /**
     * 个人信息
     * @return \think\response\View
     */
    public function index()
    {
        $miniapp = SystemMemberMiniapp::with(['miniapp'])->where(['member_id' => $this->request->member->id])->order('create_time desc')->select();
        $manage  = SystemMemberManage::with(['memberapp'])->where(['member_id' => $this->request->member->id])->select();
        foreach ($manage as $value) {
            $miniapp[] = $value->memberapp;
        }
        $view['miniapp'] = $miniapp;
        $view['bill'] = SystemMemberBill::where(['member_id' => $this->request->member->id])->order('id desc')->paginate($this->pages);
        return view()->assign($view);
    } 

    /**
     * 账户充值
     * @return \think\response\View
     */
    public function doPay(){
        if(IS_POST) {
            $param = [
                'paytype'   => $this->request->param('paytype/d',0),
                'money'     => $this->request->param('money/d',1),
                'member_id' => $this->request->member->id,
                'state'     => 0,
                'order_sn'  => order_no(),
            ];
            $this->validate($param,'Member.recharge');
            $rel = SystemMemberRecharge::create($param);
            if ($rel) {
                switch ($param['paytype']) {
                    case 1:
                        # 支付宝
                        break;
                    default:
                        $result = app('wechat')->platform()->notifyUrl(api('openapi/v1/member/recharge'))->orderNo($param['order_sn'])->amount($param['money'])->body('平台充值')->order(['trade_type' => 'NATIVE'])->payment();
                        $qrCode = new \Endroid\QrCode\QrCode($result['code_url']);
                        $qrCode->setLogoSize(70,70);
                        $qrCode->setMargin(20);
                        $qrCode->setLabel('微信扫一扫');
                        $html ='<div class="card"><div class="card-image mb20"><img class="img-responsive" src="'.$qrCode->writeDataUri().'"></div></div>';
                        return enjson(202,'成功',$html);
                        break;
                }
            }
            return enjson(0);
        }else{
            $rel = SystemMemberRecharge::where(['member_id' => $this->request->member->id])->field('state')->order('id desc')->find();
            return enjson(empty($rel->state) ? 0 : 200);
        }
    } 

    /**
     * 修改登录手机号
     */
    public function edit(){
        if(IS_POST){
            $param = [
                'id'                  => $this->request->member->id,
                'phone_id'            => $this->request->param('phone_id/s'),
                'username'            => $this->request->param('username/s'),
                'sms_code'            => $this->request->param('sms_code/s'),
                'login_safe_password' => $this->request->param('safe_password/s')
            ];
            $this->validate($param,'Member.modify');
            //判断验证码
            if(!app('sms')->isCode($param['phone_id'],$param['sms_code'])){
                return enjson(0,'验证码错误');
            }
            //验证安全密码
            if(!password_verify(md5($param['login_safe_password']),$this->request->member->safe_password)) {
                return enjson(0,'安全密码错误');
            }
            //验证码通过
            $data['phone_id'] = $param['phone_id'];
            $result = SystemMember::where('id',$param['id'])->update($data);
            return enjson($result?200:0,['url' => url('system/passport.member/index')]);
        }else{
            return view();
        }
    }
}