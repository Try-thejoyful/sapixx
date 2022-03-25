<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 微信认证服务
 */
namespace platform\apis\controller\service;
use base\ApiController;
use think\facade\Log;

class Wechat extends ApiController{

    /**
     * 微信事件推送
     * @return json
     */
    public function __call($appid, $args){
        if (empty($appid) || !preg_match('/^[A-Za-z0-9][\w|\.]*$/',$appid)) {
            return response("fail");
        }
        //公众号和小程序开放平台接入验证测试APPID
        $test_app = ['wxd101a85aa106f53e','wxc39235c15087f6f3','wx7720d01d4b2a4500','wx05d483572dcd5d8b','wx5910277cae6fd970'];
        $test_mp  = ['wx570bc396a51b8ff8','wx9252c5e0bb1836fc','wx8e1097c5bc82cde9','wx14550af28c71a144','wxa35b9c23cfe664eb'];
        try {
            if (in_array($appid,array_merge($test_app,$test_mp))){
                $server = app('wechat')->testOpenPlatform(in_array($appid,$test_mp)?:false,$appid);
                $server->addMessageListener('text',function($message, \Closure $next){
                    if(count(explode(':',$message->Content)) > 1){
                        return explode(':',$message->Content)[1]."_from_api";
                    }
                    if($message->Content == "TESTCOMPONENT_MSG_TYPE_TEXT") {
                        return 'TESTCOMPONENT_MSG_TYPE_TEXT_callback';
                    }
                });
            }else{
                $app = app('wechat')->data(['appid' => $appid],$this->request->client?'tenant':'admin')->new();
                $server = $app->getServer();
            }
            $response = $server->serve();
            return $response->getBody();
        } catch (\Exception $e) {
            return response($e->getMessage());
        }
    }

    /**
     * 微信开放平台推送车票(1次/10分钟)
     * 有了车票要保存下来,获取授权时要用
     * @return json
     */
    public function ticket(){
        try {
            $server = app('wechat')->openPlatform()->getServer();
            //处理授权成功事件
            $server->handleAuthorized(function ($message) {
                // Log::write($message,'授权成功');
            });
            //处理授权更新事件
            $server->handleAuthorizeUpdated(function ($message) {
                // Log::write($message,'授权更新');
            });
            //处理授权取消事件
            $server->handleUnauthorized(function ($message) {
                // Log::write($message,'授权取消');
            });
            //处理 VerifyTicket 推送事件（已默认处理）
            $server->handleVerifyTicketRefreshed(function ($message) {
                // Log::write($message,'Verify');
            });
            $response = $server->serve();
            return $response->send();
        } catch (\Exception $e) {
            return response($e->getMessage());
        }
    }

    /**
     * 公众号小程序授权返回后重定向
     * @return void
     */
    public function redirect(){
        $type = $this->request->param('type/d',3);
        if($type != 1 && $type != 2){
            $this->error('未找到要授权的应用类型','授权失败');
        }
        $auth_code = $this->request->param('auth_code/s');
        if(empty($auth_code)){
            $this->error('授权码,获取不成功,请重新授权!');
        }
        $url = (string)url('tenant/wechat/wechatAuth',['type' =>$type,'auth_code' => $auth_code]);
        $this->jump('正在同步授权信息,请稍后',urldecode($url));
    }
}