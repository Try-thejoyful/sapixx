<?php
/**
 * @copyright   Copyright (c) 2018 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 浏览器无权限访问控制基类
 */
namespace app\common\controller;
use think\facade\Request;
use app\common\event\User;
use app\common\model\SystemMemberMiniapp;

class Home extends Base{

    protected $member_miniapp    = []; //应用信息
    protected $member_miniapp_id = 0;  //应用信息ID
    protected $member            = []; //应用创始人信息
    protected $user;                   //登录后用户

    /**
     * 初始化类
     */
    protected function initialize(){
        parent::initialize();
        $this->member_miniapp  = self::apiAccess();   //读取应用
        if(!$this->member_miniapp){
            $this->error('应用停止服务');
        }
        $this->user                  = User::getUser();
        $this->member_miniapp_id     = $this->member_miniapp->id;
        $this->member                = $this->member_miniapp->member;  //应用创始人信息
        $assign['member_miniapp']    = $this->member_miniapp;
        $assign['member_miniapp_id'] = $this->member_miniapp_id;
        $assign['member']            = $this->member;
        $assign['user']              = $this->user;
        $this->assign($assign);
    }

    /**
     * 禁止用户登录
     */
    protected function isUserAuth($url = ''){
        if(!$this->user){
            $this->error('用户认证失败',$url);
        }
    }
   
    /**
     * 接口认证
     * @return void
     */
    protected function apiAccess() {
        $appid = $this->request->param('app/d',0);
        return SystemMemberMiniapp::where(['id' => $appid,'is_lock' => 0])->field('id,appname,service_id,member_id,create_time,update_time,mp_appid,miniapp_appid')->find();
    }
}