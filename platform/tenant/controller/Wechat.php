<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 微信应用配置
 */
namespace platform\tenant\controller;
use base\model\SystemAppsClient;
use base\model\SystemAppsRelease as Weapp;

class Wechat extends Common{

    protected $client;

    /**
     * 控制是否允许进行下面的流程
     */
    protected function initialize()
    {
        $apps = app('tenant')->getApps();
        if(!$apps){
            return redirect((string)url('tenant/store/index'))->send();
        }
        if(!$apps->app->config['open_wechat_tpl_id']){
            $this->error('当前应用,需手动配置接入,不支持一键授权');
        }
        $title = array_column($apps->client->toArray(),'title');
        $value = $apps->client->toArray();
        $this->client = array_combine($title,$value);
    }
 
    /**
     * 微信小程序
     */
    public function wechatapp(){
        $view['info'] = $this->client['wechatapp']??[];
        $this->bread([['name' =>'关于应用','url'=>(string)url('apps/index')],['name' =>'小程序']]);
        return view()->assign($view);
    }

    /**
     * 申请小程序
     */
    public function createApp(){
        if (IS_POST) {
            return enjson(0,'暂未开通,请等待升级版');
        }else{
            $this->bread([['name' =>'关于应用','url'=>(string)url('apps/index')],['name' =>'小程序','url'=>(string)url('wechat/wechatapp')],['name' =>'快速申请']]);
            return view();
        }
    }
    
    /**
     * 微信公众号
     */
    public function wechatmp(){
        $view['info'] = $this->client['wechatmp']??[];
        $this->bread([['name' =>'关于应用','url'=>(string)url('apps/index')],['name' =>'公众号']]);
        return view()->assign($view);
    }

    /**
     * 设置小程序安全域名
     */
    public function setDomain(){
        if(IS_POST){
            if(empty($this->client['wechatapp'])){
                return enjson(0,'未授权,禁止设置安全域名');
            }
            $wechatapp = $this->client['wechatapp'];
            $send = Weapp::where(['client_id' => $wechatapp['id']])->apps()->find();
            if($send && $send->state){
                return enjson(0,'审核中的小程序,精');
            }
            //读取配置
            $config = config('config.wechat_open');
            
            $rel = app('wechat')->type('wechatapp')->data($config['domain']);
            // ->postBody('wxa/modify_domain');

            code($rel);

            return enjson(200);
        }
        return enjson(10004);
    }

    /**
     * 微信开放平台授权
     */
    public function authorize(int $type = 1){
        $auth_type = $type == 1 ? 1 : 2;
        try {
            $callback = app('wechat')->getAuthorizationUrl(apis('service/wechat/redirect',['type' => $auth_type],true),$auth_type);
            return redirect(urldecode($callback));
        }catch (\Exception $e) {
            $this->error($e->getMessage());
        } 
    }

    /**
     * 授权回调处理
     */
    public function wechatAuth(int $type = 1){
        switch ($type) {
            case 1:
                $title = 'wechatmp';
                break;
            case 2:
                $title = 'wechatapp';
                break;
            default:
                $this->error('授权应用失败');
                break;
        }
        $auth_code = $this->request->param('auth_code');
        if(empty($auth_code)){
            $this->error('授权码,获取不成功,请重新授权!');
        }
        $authorization = app('wechat')->openPlatform()->getAuthorization($auth_code);
        $response = $authorization->toArray();
        if (empty($response['authorization_info'])) {
            abort(500,'Failed to get authorization_info: '.json_encode($response, JSON_UNESCAPED_UNICODE));
        }
        $param = [
            'title'   => $title, 
            'appid'   => $response['authorization_info']['authorizer_appid'],
            'secret'  => $response['authorization_info']['authorizer_access_token'],
            'app_id'  => $this->request->apps->app_id,
            'apps_id' => $this->request->apps->id,
            'config'  => [
                'authorizer_appid'         => $response['authorization_info']['authorizer_appid'],
                'authorizer_access_token'  => $response['authorization_info']['authorizer_access_token'],
                'authorizer_refresh_token' => $response['authorization_info']['authorizer_refresh_token'],
                'expires_in'               => $response['authorization_info']['expires_in'],
                'auth_code'                => $auth_code
            ]
        ];
        SystemAppsClient::edit($param);
        return redirect((string)url('tenant/apps/index'));
    }
}