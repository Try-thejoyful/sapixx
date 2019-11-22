<?php
/**
 * @copyright   Copyright (c) 2018 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 后台管理基础控制器
 */
namespace app\common\controller;
use app\common\model\ConfigWeb;
use app\common\model\Miniapp;
use app\common\event\Admin as AdminLogin;

class Admin extends Base {


    protected $web;      //站点参数
    protected $miniapp;  //当前管理应用

    protected function initialize(){
        self::isLogin(); //判断是否登录
        $miniapp_id = AdminLogin::getMiniapp();
        $miniapp   = [];
        if($miniapp_id){
            $miniapp = Miniapp::where(['id' => $miniapp_id])->field('id,title,is_openapp,miniapp_dir')->find();
        }
        $this->web         = ConfigWeb::config();  //当前站点配置
        $this->miniapp     = $miniapp;  //当前站点配置
        $assign['web']     = $this->web;
        $assign['miniapp'] = $miniapp;
        $this->assign($assign);
    }

    /**
     * 判断管理员是否登录
     * @access protected
     * @return boolean
     */
    protected function isLogin(){
        //不需要登录验证的页面
        $noLogin = ['system' =>['Admin.index'=>['login','logout']]];
        //当前请求方法
        $module     = $this->request->module();
        $controller = $this->request->controller();
        $action     = $this->request->action();
        //如果当前访问是无需登录验证则直接返回  
        if(isset($noLogin[$module])){
            if(isset($noLogin[$module][$controller]) && in_array($action,$noLogin[$module][$controller])){
                return true;
            }
        }
        if(!AdminLogin::getLoginSession()){
            AdminLogin::setlogoutSession(); 
            $this->redirect(url('system/admin.index/logout'),302);
        }
        return true;
    }

    /**
     * 方法不存在
     */
    public function _empty(){
        return $this->error('访问的页面不存在');
    }
}
