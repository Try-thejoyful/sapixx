<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 会员管理中心
 */
namespace app\common\controller\passport;
use app\common\model\SystemMember;
use app\common\model\SystemMemberMiniapp;

class Login extends Common{
   
    
/**
     * 会员首页
     */
    public function index(){
        if(IS_AJAX){
            $param = [
                'captcha'        => $this->request->param('captcha/s'),
                'phone_id'       => $this->request->param('login_id/s'),
                'login_password' => $this->request->param('login_password/s'),
            ];
            $this->validate($param,'Member.login');
            $result  = SystemMember::login($param);
            if($result){
                $this->app->manage->clearLogin();
                //判断是不是子管理员
                $condition['is_lock']  = 0;
                $condition['member_id'] = $result->id;
                $miniapp = SystemMemberMiniapp::where($condition)->order('id desc')->find();
                if(!empty($miniapp)){
                    $this->app->manage->setWeapp($miniapp);
                }
                $this->app->manage->setLogin($result);
                return enjson(302,['url' => (string)url('system/passport.index/index')]);
            }else{
                return enjson(0,'密码错误或账户已锁定');
            }
        }else{
            $view['qrcode'] = app('config')->get('config')['we_account']['account'];
            return view()->assign($view);
        }
    }

  /**
     * 会员注册
     */
    public function reg(){
        if(request()->isPost()){
            $param = [
                'username'         => $this->request->param('username/s'),
                'phone_id'         => $this->request->param('phone_id/s'),
                'password'         => $this->request->param('password/s'),
                'password_confirm' => $this->request->param('repassword/s'),
                'sms_code'         => $this->request->param('sms_code/s'),
                'captcha'          => $this->request->param('captcha/s')
            ];
            $this->validate($param,'Member.reg');
            //判断验证码
            if(!app('sms')->isCode($param['phone_id'],$param['sms_code'])){
                return enjson(403,'验证码错误');
            }
            //判断手机号是否重复
            $info = SystemMember::where(['phone_id'=>$param['phone_id']])->count();
            if($info){
                return enjson(403,'手机号重复');
            }
            //验证码通过
            $data['phone_id']      = $param['phone_id'];
            $data['username']      = $param['username'];
            $data['password']      = password_hash(md5($param['password']),PASSWORD_DEFAULT);
            $data['safe_password'] = password_hash(md5('sapixx'),PASSWORD_DEFAULT);  //设置初始安全密码
            $data['login_time']    = time();
            $data['login_ip']      = request()->ip();
            $data['update_time']   = time();
            $data['create_time']   = time();
            $rel = SystemMember::create($data);
            if($rel){
                $this->app->manage->clearLogin();
                $this->app->manage->setLogin($rel);
                return enjson(302,['url' => (string)url('system/passport.index/index')]);
            }
        }else{
            return view();
        }
    }

    /**
     * 忘记密码
     */
    public function getPassword(){
        if(request()->isPost()){
            $param = [
                'phone_id'         => $this->request->param('phone_id/s'),
                'password'         => $this->request->param('password/s'),
                'password_confirm' => $this->request->param('repassword/s'),
                'sms_code'         => $this->request->param('sms_code/s'),
                'captcha'          => $this->request->param('captcha/s')
            ];
            $this->validate($param,'Member.getpasspord');
            //判断验证码
            if(!app('sms')->isCode($param['phone_id'],$param['sms_code'])){
                return enjson(403,'短信验证码错误');
            }
            $result  = SystemMember::getPasspord($param);
            if($result){
                return enjson(200,'密码重置成功',['url' => (string)url('system/passport.Login/logout')]);
            }else{
                return enjson(403,'密码重置失败');
            }
        }else{
            return view();
        }
    }

   /**
     * 会员退出
     */
    public function logout(){
        $this->app->manage->clearLogin();
        return redirect((string)url('system/passport.login/index'));
    }
}