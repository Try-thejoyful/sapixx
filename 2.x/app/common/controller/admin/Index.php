<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 后台首页
 */
namespace app\common\controller\admin;
use app\common\model\SystemAdmin;
use app\common\model\SystemMiniapp;
use filter\Filter;

class Index extends Common{

    /**
     * 后台主框架
     */
    public function index()
    {
        return view()->assign(['miniapp' => app('admin')->getWeapp()]);
    }

    /**
     * 管理菜单
     * @return json
     */
    public function menu(string $app = 'common')
    {
        $menu = event('MenuAdmin',$this->app->http->getName());
        return json(empty($menu[0])?[]:$menu[0]);
    }
    

    /**
     * 修改密码
     */
    public function password()
    {
        if(IS_AJAX){   
            $data = [
                'password'         => $this->request->param('password/s'),
                'password_confirm' => $this->request->param('repassword/s'),
                'about'            => $this->request->param('about/s'),
                'id'               => $this->request->admin->id
            ];
            $this->validate($data,'Admin.password');
            $result = SystemAdmin::upDatePasspowrd($data);
            return enjson($result ? 200 : 0,['parent' => 1,'url'=>(string)url('system/admin.index/logout')]);
        }else{
            $view['info'] = SystemAdmin::where(['id' => $this->request->admin->id])->find();
            return view()->assign($view);
        }  
    }  

    /**
     * 后台登录
     */
    public function login()
    {
        if(IS_AJAX)
        {
            $data = [
                'captcha'        => $this->request->param('captcha/s'),
                'login_id'       => $this->request->param('login_id/s'),
                'login_password' => $this->request->param('login_password/s')
            ];
            $this->validate($data,'Admin.login');
            $result  = SystemAdmin::login($data);
            if($result){
                $this->app->admin->setlogin($result);
                return enjson(302,['url' => (string)url('system/admin.index/index')]);
            }else{
                return enjson(0,'管理帐号登录失败');
            }
        }else{
            return view();
        }
    }

    /**
     * 退出
     */
    public function logout()
    {
        $this->app->admin->clearLogin();
        return redirect((string)url('system/admin.index/login'));
    }    
}