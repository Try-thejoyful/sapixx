<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 帐号管理
 */
namespace platform\tenant\controller;
use base\model\SystemTenant;
use base\model\SystemApps;
use base\model\SystemTenantBill;

class Account extends Common{

    /**
     * 个人信息
     * @return \think\response\View
     */
    public function index(int $types = 0,int $money = 0){
        //应用
        $apps = SystemApps::where(['tenant_id'=>$this->request->tenant->id,'is_lock'=>$types])->order('id desc')->select();
        $apps->filter(function($value){
            $value->logo = $value->logo ?: DAMAIN."static/{$value->app->appname}/logo.png";
            return $value;
        });
        $view['apps'] = $apps;
        //统计
        $view['apps_count'] = SystemApps::where(['tenant_id' => $this->request->tenant->id])->count();
        $view['consumes']   = SystemTenantBill::where([['state','=',1],['money','<',0],['tenant_id','=',$this->request->tenant->id]])->sum('money');
        //账单
        $condition[] = ['tenant_id','=',$this->request->tenant->id];
        if($money){
            $condition[] = ['money',$money == 1?'>':'<',0];
        }
        $view['bill']       = SystemTenantBill::where($condition)->order('id desc')->paginate($this->pages);
         $view['breadcrumb'] = [['name' =>'控制台'],['name' =>'我的帐号','url' => (string)url('account/index')]];
        return view()->assign($view);
    }

    /**
     * 修改登录手机号
     */
    public function edit(){
        if(IS_POST){
            $param['username'] = $this->request->param('username/s');
            $this->validate($param,'Account.edit');
            $data['username'] = $param['username'];
            $data['id']       = $this->request->tenant->id;
            SystemTenant::update($data);
            return enjson(200,['url' => (string)url('account/index')]);
        }else{
            $view['breadcrumb'] = [['name' =>'控制台'],['name' =>'我的帐号','url' => (string)url('account/index')],['name' =>'基本信息']];
            return view()->assign($view);
        }
    }

   /**
     *修改绑定手机号
     */
    public function phone()
    {
        if (IS_AJAX) {
            $param = [
                'sms_code' => $this->request->param('sms_code/d'),
                'phone_id' => $this->request->param('phone_id/d'),
            ];
            $this->validate($param,'Account.phone');
            if(!app('sms')->isCode($param['phone_id'],$param['sms_code'])){
                return enjson(403,'验证码错误');
            }
            $rel = SystemTenant::where(['phone_id' => $param['phone_id']])->find();
            if($rel){
                return enjson(403,'手机号重复');
            }
            $data['phone_id'] = $param['phone_id'];
            $data['id']       = $this->request->tenant->id;
            SystemTenant::update($data);
            return enjson(200,['url' => (string)url('account/index')]);
        } else {
            $view['breadcrumb'] = [['name' =>'控制台'],['name' =>'我的帐号','url' => (string)url('account/index')],['name' =>'绑定手机']];
            return view()->assign($view);
        }
    }

    /**
     * 修改密码
     */
    public function password()
    {
        if (IS_AJAX) {
            $param = [
                'login_password' => $this->request->param('login_password/s'),
                'password'       => $this->request->param('password/s'),
                'repassword'     => $this->request->param('repassword/s'),
            ];
            $this->validate($param,'Account.password');
            $data['password'] = password_hash(md5($param['password']), PASSWORD_DEFAULT);
            $data['id']       = $this->request->tenant->id;
            SystemTenant::update($data);
            return enjson(200,['is_parent' => true,'url' => (string)url('tenant/index/logout')]);
        } else {
            $view['breadcrumb'] = [['name' =>'控制台'],['name' =>'我的帐号','url' => (string)url('account/index')],['name' =>'修改密码']];
            return view()->assign($view);
        }
    }

    /**
     *安全密码
     */
    public function safePassword()
    {
        if (IS_AJAX) {
            $param = [
                'sms_code'              => $this->request->param('sms_code/d'),
                'safe_password'         => $this->request->param('safe_password/d'),
                'safe_password_confirm' => $this->request->param('safe_password_confirm/d'),
            ];
            $this->validate($param,'Account.safepassword');
            //判断验证码
            if(!app('sms')->isCode($this->request->tenant->phone_id,$param['sms_code'])){
                return enjson(403,'验证码错误');
            }
            $data['safe_password'] = password_hash(md5($param['safe_password']),PASSWORD_DEFAULT);
            $data['id']            = $this->request->tenant->id;
            SystemTenant::update($data);
            return enjson(200,['url' => (string)url('account/index')]);
        } else {
            $view['breadcrumb'] = [['name' =>'控制台'],['name' =>'我的帐号','url' => (string)url('account/index')],['name' =>'安全密码']];
            return view()->assign($view);
        }
    }


    /**
     * 账户充值
     * @return \think\response\View
     */
    public function recharge(){
        if(IS_POST){
            $param = [
                'money' => $this->request->param('money/d'),
                'agree' => $this->request->param('agree/d',0)
            ];
            $this->validate($param,'Account.recharge');
        }else{
            $view['breadcrumb'] = [['name' =>'控制台'],['name' =>'我的帐号','url' => (string)url('account/index')],['name' =>'帐号充值']];
            return view()->assign($view);
        }
    } 

    /**
     * 检测手机号是否重复
     */
    public function isphone(){
        $phone_id  = $this->request->param('phone_id');
        $this->validate(['phone_id' => $phone_id],'Account.getsms');
        $result = SystemTenant::where(['phone_id' => $phone_id])->find();
        if($result){
            return json(['error'=>'手机号已绑定其它帐号']);
        }else{
            return json(['ok'=>'手机号可用']);
        }
    }
    
    /**
     * 获取指定手机短信
     * @return void
     */
    public function getPhoneSms(){
        $phone_id = $this->request->param('phone_id/s');
        $this->validate(['phone_id' => $phone_id],'Account.getsms');
        $sms = app('sms')->getCode($phone_id);
        return enjson(204,$sms);
    }

    /**
     * 获取已绑定短信
     * @return void
     */
    public function getSms(){
        $sms = app('sms')->getCode($this->request->tenant->phone_id);
        return enjson(204,$sms);
    }

    /**
     * 切换管理已开通的应用
     * @param integer $id 用户ID
     */
    public function manage(int $id = 0){
        $rel = SystemApps::where(['tenant_id' => $this->request->tenant->id,'is_lock' => 0,'id' => $id])->find();
        if(empty($rel)){
            return enjson(0,'此应用已被禁用');
        }
        $this->app->tenant->clearApps();
        $this->app->tenant->setApps($rel->id);
        return enjson(204);
    }
}