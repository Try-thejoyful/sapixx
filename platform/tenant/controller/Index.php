<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 租户端
 */
namespace platform\tenant\controller;
use base\model\SystemTenant;
use base\model\SystemApps;
use think\facade\Config;
use think\facade\Cookie;

class Index extends Common
{

    /**
     * 租户首页
     */
    public function index()
    {
        return view();
    }

    /**
     * 应用控制台跳转
     */
    public function welcome()
    {
        if($this->request->apps){
            return redirect((string)url($this->request->app->appname.'/tenant/index'));
        }else{
            return redirect((string)url('tenant/store/index'));
        }
    }

   /**
     * 管理菜单
     * @return json
     */
    public function menu()
    {
        $menu = config('tenant');
        if($this->request->apps){
            $menu = array_merge($this->app->configs->tenant($this->request->apps->app->appname),$menu);
        }
        return enjson(204,$menu);
    }
    
    /**
     * 会员首页
     */
    public function login()
    {
        if (IS_POST) {
            $param = [
                'phone_id'       => $this->request->param('phone_id/d'),
                'login_password' => $this->request->param('password/s'),
                'captcha'        => $this->request->param('captcha/s'),
                'settemp'        => $this->request->param('settemp/d',0)
            ];
            $this->validate($param, 'Account.login');
            $rel = SystemTenant::where(['phone_id' => $param['phone_id']])->find();
            if (!$rel || !password_verify(md5($param['login_password']),$rel->password)) {
                return enjson(403,'登录失败或密码错误');
            }
            $rel->login_time = time();
            $rel->login_ip   = request()->ip();
            $rel->save();
            if ($rel) {
                $this->app->tenant->clearLogin();
                //批量处理锁定应用
                $apps_ids = SystemApps::where(['tenant_id' => $rel->id,'is_lock' => 0])->whereTime('end_time','<=',time())->column('id');
                if(!empty($apps_ids)){
                    SystemApps::where(['id' => $apps_ids])->update(['is_lock' => 1]);
                }
                //读取默认应用
                $weapp = SystemApps::where(['tenant_id' => $rel->id,'is_lock' => 0])->field('id')->order('is_default desc,id desc')->limit(2)->select();
                if(!$weapp->isEmpty()){
                    $this->app->tenant->setApps($weapp->toArray()[0]['id']);
                }
                $this->app->tenant->setLogin($rel->id);
                if($param['settemp'] == 1){
                    $this->app->tenant->setTempPassword(['user' => $param['phone_id'],'password' => $param['login_password']]);
                }else{
                    $this->app->tenant->clearTempPassword();
                }
                return enjson(302,['url' => (string)url('tenant/index/index')]);
            }
        } else {
            $view['qrcode'] = Config::get('config.we_account.account');
            $view['login']  = $this->app->tenant->getTempPassword();
            return view()->assign($view);
        }
    }

    /**
     * 生成登录二维码
     * @return void
     */
    public  function wechatQrcode(){
        if(IS_POST){
            $access_code = app('code')->en(uuid(0),'','ENCODE',60);
            $response = app('wechat')->client('admin')->data([
                'expire_seconds' => 60,
                'action_name' => 'QR_STR_SCENE',
                'action_info' => [
                    'scene' => [
                        'scene_str' => $access_code
                        ]
                    ]
            ])->postJson('cgi-bin/qrcode/create');
            Cookie::set('login_ticket',$access_code,$response['expire_seconds']);
            return enjson(204,['url' => $response['url']]);
        }
        return enjson(404);
    }

    /**
     *检查绑定是否成功
     */
    public  function checkWechatQrcode(){
        if(IS_POST){
            if(Cookie::has('login_ticket')){
                $ticket = Cookie::get('login_ticket');
                $access_code = app('code')->de($ticket);
                if(!$access_code){
                    return enjson(403,'二维码已过期');
                }
                $tenant = SystemTenant::where(['ticket' => $access_code,'is_lock' => 0])->hidden(['safe_password,password,phone_id'])->find();
                if ($tenant) {
                    $tenant->login_time = time();
                    $tenant->login_ip   = request()->ip();
                    $tenant->ticket     = null;
                    $tenant->save();
                    $this->app->tenant->clearLogin();
                    //批量处理锁定应用
                    $apps_ids = SystemApps::where(['tenant_id' => $tenant->id,'is_lock' => 0])->whereTime('end_time','<=',time())->column('id');
                    if(!empty($apps_ids)){
                        SystemApps::where(['id' => $apps_ids])->update(['is_lock' => 1]);
                    }
                    //读取默认应用
                    $weapp = SystemApps::where(['tenant_id' => $tenant->id,'is_lock' => 0])->field('id')->order('is_default desc,id desc')->limit(2)->select();
                    if(!$weapp->isEmpty()){
                        $this->app->tenant->setApps($weapp->toArray()[0]['id']);
                    }
                    $this->app->tenant->setLogin($tenant->id);
                    return enjson(302,['url' => (string)url('tenant/index/index')]);
                }
            }
        }
        return enjson(204,'检测中'); 
    }

    /**
     * 会员注册
     */
    public function register()
    {
        if (request()->isPost()) {
            $param = [
                'phone_id'   => $this->request->param('phone_id/s'),
                'password'   => $this->request->param('password/s'),
                'repassword' => $this->request->param('repassword/s'),
                'sms_code'   => $this->request->param('sms_code/s'),
            ];
            $this->validate($param, 'Account.register');
            if (!app('sms')->isCode($param['phone_id'],$param['sms_code'])) {
                return enjson(403, '验证码错误');
            }
            //判断手机号是否重复
            $info = SystemTenant::where(['phone_id' => $param['phone_id']])->count();
            if ($info) {
                return enjson(403, '手机号重复');
            }
            //验证码通过
            $data['username']   = '用户_'.getcode(6);
            $data['phone_id']   = $param['phone_id'];
            $data['login_time'] = time();
            $data['login_ip']   = request()->ip();
            $data['parent_id']  = 0;
            if(empty($data['password'])){
                $data['password'] = password_hash(md5($param['password']), PASSWORD_DEFAULT);
            }
            if(empty($data['safe_password'])){
                $data['safe_password'] = password_hash(md5(substr($param['phone_id'],-6)), PASSWORD_DEFAULT);
            }
            $rel = SystemTenant::create($data);
            if ($rel) {
                $this->app->tenant->clearLogin();
                $this->app->tenant->setLogin($rel->id);
                return enjson(302,['url' => (string)url('tenant/index/index')]);
            }
        } else {
            return view();
        }
    }

    /**
     * 忘记密码
     */
    public function forgot()
    {
        if (request()->isPost()) {
            $param = [
                'phone_id'   => $this->request->param('phone_id/s'),
                'password'   => $this->request->param('password/s'),
                'repassword' => $this->request->param('repassword/s'),
                'sms_code'   => $this->request->param('sms_code/s'),
            ];
            $this->validate($param, 'Account.register');
            if (!app('sms')->isCode($param['phone_id'],$param['sms_code'])) {
                return enjson(403, '验证码错误');
            }
            $rel = SystemTenant::where(['phone_id' => $param['phone_id']])->find();
            if (!$rel) {
                return enjson(403, '找回密码失败');
            }
            $rel->login_time = time();
            $rel->login_ip   = request()->ip();
            $rel->password   = password_hash(md5($param['password']), PASSWORD_DEFAULT);
            $rel->save();
            if ($rel) {
                $this->app->tenant->clearLogin();
                $this->app->tenant->setLogin($rel->id);
                return enjson(302,['url' => (string)url('tenant/index/index')]);
            }
        } else {
            return view();
        }
    }

    /**
     * 会员退出
     */
    public function logout()
    {
        $this->app->tenant->clearLogin();
        return redirect((string)url('tenant/index/login'));
    }

    /**
     * 获取指定手机短信
     * @return void
     */
    public function getPhoneSms(){
        $phone_id = $this->request->param('phone_id/s');
        $this->validate(['phone_id' => $phone_id],'Account.getsms');
        $rel = app('sms')->getCode($phone_id);
        if(IS_DEBUG){
            return enjson(202,'Debug验证码:'.$rel['code']);
        }
        return enjson(204);
    }

    /**
     * 获取已绑定短信
     * @return void
     */
    public function getSms(){
        $phone_id = $this->request->param('phone_id/s');
        $this->validate(['phone_id' => $phone_id],'Account.getsms');
        $info = SystemTenant::where(['phone_id' => $phone_id])->find();
        if (!$info) {
            return enjson(403,'手机号未注册');
        }
        $rel = app('sms')->getCode($info->phone_id);
        if(IS_DEBUG){
            return enjson(202,'Debug验证码:'.$rel['code']);
        }
        return enjson(204);
    }
}