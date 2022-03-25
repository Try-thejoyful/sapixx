<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 小程序公共接口
 */
namespace platform\apis\controller\common;
use base\ApiController;
use base\model\SystemUser;
use base\model\SystemUserRuid;

class Weapp extends ApiController
{

    /**
     * 小程序登录接口
     * @return void
     */
    public function login(){
        if(IS_POST){
            try {
                $param = [
                    'code'   => $this->request->param('code/s'),
                    'invite' => $this->request->param('invite/s',''),
                ];
                $this->validate($param,'Weapp.login');
                $data = [
                    'appid'      => $this->request->client->appid,
                    'js_code'    => $param['code'],
                    'grant_type' => 'authorization_code',
                ];
                $is_open_wechat = $this->request->app->config['is_open_wechat']??false;
                if($is_open_wechat){
                    $data['component_appid']        = 'component_appid';
                    $data['component_access_token'] = 'component_access_token';
                    $apiurl = 'sns/component/jscode2session';
                }else{
                    $data['secret'] = $this->request->client->secret;
                    $apiurl = 'sns/jscode2session';
                }
                $wechat = app('wechat')->data($data)->get($apiurl);
                if($wechat['code'] != 200){
                    return enjson(11101,$wechat['message']);
                }
                //判断是登录还是注册
                $rel = SystemUser::addWechatUser(['unionid' => $wechat['data']['unionid'],'apps_id' => $this->request->apps->id,'invite' => $param['invite']]);
                if(empty($rel)){
                    return enjson(11106);
                }
                //获取(注册/登录)数据
                $ruid['uid']       = $rel->id;
                $ruid['client_id'] = $this->request->client->id;
                $ruid['apps_id']   = $this->request->apps->id;
                $ruid['login_id']  = $wechat['data']['openid'];
                $ruid['secret']    = $wechat['data']['session_key'];
                $result = SystemUserRuid::addWechatUserRuid($ruid);
                if(empty($result)){
                    return enjson(403,'用户认证失败');
                }
                //返回信息
                $return['token']      = app('jwt')->enJwt($rel->id);
                $return['uid']        = $rel->id;
                $return['ucode']      = $rel->invite_code;
                $return['session_id'] = app('session')->getId();
                return enjson(200,$return);
            } catch (\Exception $e) {
                return enjson(10001,$e->getMessage());
            }
        }
        return enjson(403);
    }
}