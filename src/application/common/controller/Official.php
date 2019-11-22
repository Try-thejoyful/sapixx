<?php
/**
 * @copyright   Copyright (c) 2018 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 公众号开发默认继承基类
 */
namespace app\common\controller;
use think\facade\Request;
use app\common\model\ConfigWeb;
use app\common\event\User;
use encrypter\Encrypter;

class Official extends Base{

    protected $miniapp;             //小程序配置   
    protected $member_miniapp_id;   //访问小程序ID
    protected $service_id;          //访问小程序的服务ID
    protected $user;                //登录后用户
    protected $web;                 //站点参数
    
    /**
     * 初始化类
     */
    protected function initialize(){
        //读取应用
        $this->miniapp  = self::apiAccess();
        if(!$this->miniapp){
            $this->error('访问公众号服务出错');
        }
        //判断是否授权登录
        $this->user = User::getUser();
        if(!$this->user){
            $this->redirect('system/event.wechatMp/putWechat',['app' => $this->miniapp->id,'url' => Encrypter::cpEncode(Request::url())]);
        }
        User::setUcode();   //服务端缓冲邀请码
        //设置常用参数
        $this->member_miniapp_id     = $this->miniapp->id;
        $this->service_id            = $this->miniapp->service_id;
        $this->web                   = ConfigWeb::config(); //当前站点配置
        $this->ucode                 = User::getUcode(); //邀请码
        //传参数到模板调用
        $assign['user']              = $this->user;
        $assign['invite_code']       = $this->user ? $this->user['invite_code']:'';
        $assign['web']               = $this->web;
        $assign['miniapp']           = $this->miniapp;
        $assign['member_miniapp_id'] = $this->member_miniapp_id;
        $assign['ucode']             = $this->ucode;
        $this->assign($assign);
    }

     /**
     * 判断当前页面的后退网址
     * @access protected
     * @return boolean
     */
    protected function backUrl(){
        $url     = input('backurl','','strip_tags'); 
        $referer = Request::header('referer');
        if (empty($url) && isset($referer)) {
            return $referer;
        }else{
            return empty($url) ? Request::root(true) : $url;
        }
    }
   
    /**
     * 接口认证
     * @return void
     */
    protected function apiAccess() {
        $app = Request::param('app/d',0);
        return model('MemberMiniapp')->where(['id' => $app,'is_lock' => 0])->field('id,appname,service_id,create_time,update_time,mp_appid,miniapp_appid')->cache(360)->find();
    }
}
