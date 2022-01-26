<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 短信验证码服务
 */
namespace app\common\command\provider;
use think\Request;
use think\App;
use think\facade\Session;
use app\common\model\SystemMember;
use app\common\model\SystemMemberBill;
use bingher\sms\AliSms;

class Sms
{
    
    const sms_session_name  = 'sapixx#com/smscode';  //SESSION值
    protected $alisms;
    protected $config;

    public function __construct(App $app)
    {
        $this->app = $app;
      
    }
    
    /**
     * 短信验证码发送
     * @param integer $phone_id  接受手机号
     * @param integer $member_id  用户ID
     * @param string  $tpl_name 签名
     * @return void
     */
    public function code(array $param,int $member_id = 0){
        //手机号验证码
        $config = config('config');
        if(empty($config['aliyun_sms'])){
            exitjson(403,'服务商未配置短信服务');
        }
        $config = $config['aliyun_sms'];
        if(!isset($param['phone_id'])){
            exitjson(403,'手机号未输入');
        }
        $data['phone_id'] = $param['phone_id'];
        $data['code']     = getcode();
        //开启调试,发送本地调试
        if(!IS_DEBUG){
            if($member_id > 0 && !empty($config['price'])){
                $rel = SystemMember::moneyJudge($member_id,$config['price']);
                if($rel){
                    exitjson(403,'帐号余额不足,请联系应用服务商');
                }
                SystemMemberBill::create(['money' => -$config['price'],'member_id' => $member_id,'message'=> '发送短信费用']);
                SystemMember::moneyUpdate($member_id,-$config['price']);
            }
            $alisms = new AliSms($config);
            $rel = $alisms->template($config['template_code'])->param(['code'=>$data['code']])->mobile($data['phone_id'])->send();
            if(isset($rel) && $rel != 1){
                exitjson(403,$rel);
            }
        }
        self::setCode($data);
        return $data;
    }

    /**
     * 设置验证码
     * @param  string $phone_id 验证手机号
     * @param  string $sms_code 验证码验证码
     */
    public function setCode(array $data){
        Session::set(self::sms_session_name,$data);
        Session::save();
    }

    /**
     * 判断验证码
     * @param  string $phone_id 验证手机号
     * @param  string $sms_code 验证码验证码
     */
    public function isCode($phone_id,$sms_code){
        if(!Session::has(self::sms_session_name)){
            return false;
        }
        $smscode = Session::get(self::sms_session_name);
        if($smscode['phone_id'] != $phone_id || $smscode['code'] != $sms_code){
            return false;
        }
        Session::delete(self::sms_session_name);
        Session::save();
        return true;
    }
}