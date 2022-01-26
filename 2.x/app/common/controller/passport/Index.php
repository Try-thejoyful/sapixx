<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 后台公共调用模块
 */
namespace app\common\controller\passport;
use app\common\model\SystemMemberMiniapp;
use app\common\model\SystemMemberManage;
use app\common\model\SystemMember;
use app\common\model\SystemMiniapp;

class Index extends Common{
    
    /**
     * 后台主框架
     */
    public function index(){
        $condition = [];
        $condition['is_lock'] = 0;
        if($this->request->member->parent_id){
            $condition['id'] = $this->request->member->bind_member_miniapp_id;
        }else{
            $condition['member_id'] = $this->request->member->id;
        }
        $lists = SystemMemberMiniapp::with('miniapp')->where($condition)->field('id,miniapp_id,appname,head_img,is_lock')->order('id desc')->select();
        $lists->filter(function($value){
            $value->head_img = $value->head_img ?: "/static/{$value->miniapp->miniapp_dir}/logo.png";
            return $value;
        });
        $view['apps'] = $lists;
        if ($this->request->weapp){
            $view['appname'] = $this->request->weapp->appname;
            $view['welcome'] = (string)url('system/passport.member/index');
        }else{
            $view['appname'] = '应用中心';
            $view['welcome'] = (string)url('system/passport.store/index');
        }
        return view()->assign($view);
    }


    /**
     * 管理菜单
     * @return json
     */
    public function menu()
    {
        $menu = [];
        if ($this->request->weapp){
            $app_menu  =  [];
            if($this->request->weapp->member_id  == $this->request->member->id && $this->request->lock_config == 0){
                $app_menu = event('Menu','common')[0] ?? [];
            }
            $menu = event('Menu',$this->request->weapp->miniapp->miniapp_dir)[0] ?? [];
            if(!empty($app_menu)){
                $menu = array_merge($menu,$app_menu);
            }
        }else{
            $menu = [
                [
                    'name' => '关于应用',
                    'menu' => [
                        ['name' =>'应用商店','url'=> (string)url('system/passport.store/index')],
                        ['name' =>'我的帐号','url'=> (string)url('system/passport.member/index')],
                    ]
                ] 
            ];
        }
        return json($menu);
    }
        
    /**
     * 改变当前管理的自己的应用
     * @return json
     */
    public function manageApp(int $id)
    {
        $rel = SystemMemberMiniapp::where(['id' => $id,'member_id' => $this->request->member->id])->find();
        if(empty($rel)){
            $manage = SystemMemberManage::where(['member_miniapp_id' => $id,'member_id' => $this->request->member->id])->find();
            if(empty($manage)){
                return enjson(403,'无权限管理此应用');
            }
            $rel = $manage->memberapp;
        }
        if($rel->is_lock == 1){
            return enjson(0,'此应用被禁止管理');
        }
        $this->app->manage->setWeapp($rel);
        return enjson(200);
    }

    /**
     * 修改密码
     */
    public function password()
    {
        if(IS_AJAX){   
            $data = [
                'id'                  => $this->request->member->id,
                'login_safe_password' => $this->request->param('safe_password/s'),
                'password'            => $this->request->param('password/s'),
                'password_confirm'    => $this->request->param('repassword/s'),
            ];
            $this->validate($data,'Member.password');
            if(!password_verify(md5($data['login_safe_password']),$this->request->member->safe_password)) {
                return enjson(0,"安全密码错误");
            }
            $result = SystemMember::upDatePasspowrd($this->request->member->id,$data['password']);
            return enjson($result?200:0,['parent' => 1,'url' => (string)url('system/passport.login/logout')]);
        }else{
            return view();
        }  
    }  
  
   /**
     * 修改安全密码
     */
    public function safePassword(){
        if(IS_AJAX){
            $data =  [
                'id'                    => $this->request->member->id,
                'safe_password'         => $this->request->param('safe_password/s'),
                'safe_password_confirm' => $this->request->param('safe_password_confirm/s'),
            ];
            $this->validate($data,'Member.safepassword');
            $result = SystemMember::updateSafePasspord($this->request->member->id,$data['safe_password']);
            return enjson($result?200:0,['url' => (string)url('system/passport.member/index')]);
        }else{
            return view();
        }
    }
}