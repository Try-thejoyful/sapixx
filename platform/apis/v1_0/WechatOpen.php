<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 后台页面
 */
namespace app\common\api\v1;
use base\command\BaseController;
use base\model\SystemApps;
use base\model\SystemAppsToken;
use EasyWeChat\OpenPlatform\Server\Guard;
use EasyWeChat\Kernel\Messages\Text;
use think\facade\Log;
use Exception;

class WechatOpen extends BaseController{

    /**
     * 微信开放平台推送车票(1次/10分钟)
     * 有了车票要保存下来,获取授权时要用
     * @return json
     */
    public function ticket(){
        try {
            $server = app('wechat')->open()->server;
            // 处理授权成功事件
            $server->push(function ($message) {

            }, Guard::EVENT_AUTHORIZED);
            // 处理授权更新事件
            $server->push(function ($message) {

            }, Guard::EVENT_UPDATE_AUTHORIZED);
            //处理授权取消事件
            $server->push(function ($message) {
                SystemAppsToken::where(['authorizer_appid' => $message['AuthorizerAppid']])->delete();
            }, Guard::EVENT_UNAUTHORIZED);
            $server->serve();
            return response("success");
        }catch (Exception $e) {
            $this->error($e->getMessage());
        }
    }

     /**
     * 微信开放平台事件接受
     * @return json
     */
    public function __call($appid, $args)
    {
        try {
            //公众号和小程序开放平台接入验证
            if ($appid == 'wx570bc396a51b8ff8' || $appid == 'wxd101a85aa106f53e') {
                $app = $appid == 'wx570bc396a51b8ff8' ? app('wechat')->open()->officialAccount($appid) : app('wechat')->open()->miniProgram($appid);
                $app->server->push(function ($message) {
                    switch ($message['MsgType']) {
                        case 'event':
                            return $message['Event'].'from_callback';
                            break;
                        case 'text':
                            if ($message['Content'] == "TESTCOMPONENT_MSG_TYPE_TEXT") {
                                return 'TESTCOMPONENT_MSG_TYPE_TEXT_callback';
                            } else {
                                $authCode = explode(":",$message['Content'])[1];
                                return new Text($authCode."_from_api");
                            }
                            break;
                        default;
                            return new Text("wecaht open account verify");
                            break;
                    }
                });
            } else {
                $miniapp = SystemApps::whereOr(['miniapp_appid' => $appid,'mp_appid' => $appid])->find();
                if(empty($miniapp)){
                    return response("fail");
                }
                if($miniapp->mp_appid == $appid){
                    $app = app('wechat',['weapp_id' => $miniapp->id])->mp();
                    $is_miniapp = 0;
                }else{
                    $app = app('wechat',['weapp_id' => $miniapp->id])->app();
                    $is_miniapp = 1;
                }
                $tenant_app_id = $miniapp->id;
                $app->server->push(function($message) use ($tenant_app_id,$is_miniapp){
                    if($message['MsgType'] == 'event'){
                        $keyword = isset($message['EventKey']) ? $message['EventKey'] : $message['Event'];
                    }else{
                        $keyword = $message['Content'];
                    }
                    //处理微信通知事件
                });
            }
            $app->server->serve()->send();
        }catch (Exception $e) {
            $this->error($e->getMessage());
        }
    }
}