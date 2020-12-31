<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 后台页面
 */
namespace app\common\api\v1;
use app\common\command\BaseController;
use app\common\model\SystemMember;
use app\common\model\SystemMemberBill;
use app\common\model\SystemMemberRecharge;
use EasyWeChat\Kernel\Messages\Text;
use think\facade\Cookie;
use think\facade\Log;

class Member extends BaseController{

    /**
     * 充值回调
     * @return void
     */
    public function recharge(){
        return app('wechat')->platform()->notify(function($message,$fail){
            $rel = SystemMemberRecharge::where(['order_sn' => $message['out_trade_no'],'state' => 0])->find();
            if (empty($rel)) {
                return true;
            }
            if ($message['result_code'] === 'SUCCESS'){
                if($message['result_code'] === 'SUCCESS'){
                    $ispay = app('wechat')->wepay()->order->queryByOutTradeNumber($rel->order_sn);
                    if ($ispay['return_code'] === 'SUCCESS') {
                        if ($ispay['result_code'] === 'SUCCESS') {
                            if ($ispay['trade_state'] === 'SUCCESS'){
                                if($ispay['total_fee'] == $rel->money * 100){
                                    $rel->state          = 1;
                                    $rel->transaction_id = $ispay['transaction_id'];;
                                    $rel->save();
                                }
                                SystemMemberBill::create(['money' => $ispay['total_fee']/100,'member_id'=>$rel->member_id,'message' =>'帐号充值']);
                                SystemMember::moneyUpdate($rel->member_id,$ispay['total_fee']/100);
                                return true;
                            }
                        }
                    }
                }
            }
            return $fail('通信失败,请稍后再通知我');
        });
    }
    
    /**
     * 默认方法
     * @return void
     */
    public function getSms(){
        if(IS_AJAX){
            $param['phone_id'] = $this->request->param('phone_id/s');
            $param['type'] = $this->request->param('type/d',0);
            $this->validate($param,'Member.phone');
            $member  = SystemMember::where(['phone_id' => $param['phone_id']])->find();
            if($param['type'] == 1){
                if(empty($member)) {
                    return enjson(0,'手机号不存在');
                }
            }else{
                if(!empty($member)) {
                    return enjson(0,'手机号已使用');
                }
            }
            $sms = app('sms')->code($param)['code'];
            return enjson(202,'成功',IS_DEBUG ? $sms : []);
        }else{
            $this->error('页面不存在');
        }
    }

    /**
     * 扫码登录(关注公众号登录)
     * @return void
     */
    public function makeLoginQrcode(){
        if(IS_AJAX){
            if(app('config')->get('config')['we_account']['account']){
                $rel = app('wechat')->mp(true)->qrcode->temporary('QR_SCENE_LOGIN',getcode(32),false);
                Cookie::set('login_ticket',$rel['ticket'],60);
                Cookie::save();
                return enjson(200,'成功',$rel['url']);
            }
            return enjson(0,'未开通微信扫码登录');
        }else{
            $this->error('页面不存在');
        }
    }

    /**
     * 检测是否扫码
     */
    public function isScanQrcode(){
        if(IS_AJAX){
            if(Cookie::has('login_ticket')){
                $member = SystemMember::where(['ticket' => Cookie::get('login_ticket')])->find();
                if($member){
                    $member->ticket = '';   //Ticket
                    $member->save();
                    $this->app->manage->setLogin($member);
                    return enjson(200,'成功',['url' => (string)url('system/passport.index/index')]);
                }
            }
            return enjson(0,'未扫码'); 
        }else{
            $this->error('页面不存在');
        }
    }
    
    /**
     *  发起微信授权
     */
    public function scanLogon(){
        try {
            $app = app('wechat')->mp(true);
            $app->server->push(function ($message) {
                Log::write($message);
                switch ($message['MsgType']) {
                    case 'event':
                        $open_id['appid']  = app('filter')->filter_escape($message['FromUserName']);  //openid
                        if($message['Event'] == 'subscribe' || $message['Event'] == 'SCAN'){ //关注|扫描带参数二维码事件
                            $member = SystemMember::where(['open_id' => $open_id['appid']])->field('open_id')->find();
                            if($member){
                                $member->ticket = app('filter')->filter_escape($message['Ticket']);  //Ticket
                                $member->save();
                                return new Text('你好,你刚刚登录了「'.app('config')->get('config')['site']['title'].'」');
                            }else{
                                return new Text('你好,你还未注册「'.app('config')->get('config')['site']['title'].'」帐号,无法登录');
                            }
                        }
                        break;
                    default:
                        break;
                }
            });
            $response = $app->server->serve();
            return $response;
        }catch (Exception $e) {
            $this->error('授权失败');
        }
    }
}