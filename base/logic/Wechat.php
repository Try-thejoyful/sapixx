<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 微信公众号和小程序服务
 */
namespace base\logic;

use base\model\SystemAppsClient;
use think\Request;
use think\Service;
use think\facade\Config;
use EasyWeChat\OpenPlatform\AuthorizerAccessToken;
use EasyWeChat\OpenPlatform\Application as OpenPlatform;
use EasyWeChat\OfficialAccount\Application as Official;
use EasyWeChat\MiniApp\Application as MiniApp;

class Wechat extends Service
{
    protected $request;
    protected $api;
    protected $config; //开发平台配置
    protected $client; //租户应用配置
    protected $openPlatform = false;
    protected $jssdk = ["checkJsApi","invokeMiniProgramAPI","launchMiniProgram","hideMenuItems",'showMenuItems','hideAllNonBaseMenuItem','showAllNonBaseMenuItem','scanQRCode',"onMenuShareTimeline","onMenuShareAppMessage","closeWindow","getNetworkType","previewImage","onVoiceRecordEnd","onVoicePlayEnd",'chooseWXPay','chooseCard','openCard','addCard','openAddress','chooseImage','previewImage','uploadImage','downloadImage','getLocalImgData'];
    protected $data  = [];

    public function __construct(Request $request)
    {
        $this->request  = $request;
    }

    /**
     * 开放平台实例
     * @return object
     */
    public function openPlatform(){
        try {
            $wechat_open = Config::get('config.wechat_open');
            $config = [
                'app_id'  => $wechat_open['app_id'],
                'secret'  => $wechat_open['secret'],
                'token'   => $wechat_open['token'],
                'aes_key' => $wechat_open['aes_key'],
            ]; 
            $config['http']['timeout'] = 5;
            $config['http']['retry']   = true;
            $config['http']['throw']   = false;
            return new OpenPlatform($config);
        } catch (\Exception $e) {
            return abort(11003,$e->getMessage());
        }
    }
    
    /**
     * 开放平台接入测试实例
     * @param boolean $is_officialAccess
     * @param string|null $appid
     * @return void
     */
    public function testOpenPlatform($is_officialAccess = false,string $appid = null){
        try {
            $app = $this->openPlatform();
            $account = $app->getAccount();
            $config  = ['app_id' => $account->getAppId(),'secret' => $account->getSecret(),'token' => $account->getToken(),'aes_key' => $account->getAesKey()];  
            $componentAccessToken  = $app->getComponentAccessToken();
            $authorizerAccessToken =  new AuthorizerAccessToken($appid,$componentAccessToken->getToken());
            if($is_officialAccess){
                return $app->getOfficialAccount($authorizerAccessToken,$config)->getServer();
            }else{
                return $app->getMiniApp($authorizerAccessToken,$config)->getServer();
            }
        } catch (\Exception $e) {
            exitjson(11003,$e->getMessage());
        }
    }

    /**
     * 拼接授权地址
     * @param boolean $url
     * @param integer $auth_type
     * @return string
     */
    public function getAuthorizationUrl($url = false,$auth_type = 3){
        $app     = $this->openPlatform();
        $api     = $app->getClient();
        $account = $app->getAccount();
        $componentAccessToken = $app->getComponentAccessToken()->getToken(); //第三方平台component_access_token
        $response = $api->post('/cgi-bin/component/api_create_preauthcode',['json' => [
            'component_access_token' => $componentAccessToken,
            'component_appid'        => $account->getAppId()
        ]]);
        if ($response->isFailed()) {
            return abort(10001,$response);
        }
        if(isset($response['errcode'])){
            return abort($response['errcode'],$response['errmsg']);
        }
        $queries = [
            'component_appid' => $account->getAppId(),
            'pre_auth_code'   => $response['pre_auth_code'],
            'redirect_uri'    => $url,
            'auth_type'       => $auth_type,
        ];
        return 'https://mp.weixin.qq.com/cgi-bin/componentloginpage?'.http_build_query($queries);
    }

    /**
     * 开放平台授权应用信息
     * @param boolean $url
     * @param integer $auth_type
     * @return string
     */
    public function getAuthorizerInfo($appid){
        $app     = $this->openPlatform();
        $api     = $app->getClient();
        $account = $app->getAccount();
        $componentAccessToken = $app->getComponentAccessToken()->getToken(); //第三方平台component_access_token
        $response = $api->post('/cgi-bin/component/api_get_authorizer_info',['json' => [
            'component_access_token' => $componentAccessToken,
            'component_appid'        => $account->getAppId(),
            'authorizer_appid'       => $appid
        ]]);
        if ($response->isFailed()) {
            return abort(10001,$response);
        }
        if(isset($response['errcode'])){
            return abort($response['errcode'],$response['errmsg']);
        }
        return $response;
    }

     /**
     * 读取配置
     * @return void
     */
    private function getClient($type = 'api'){
        try {
            switch ($type) {
                case 'wechatapp':
                    $this->client = SystemAppsClient::where(['title' => 'wechatapp'])->apps()->find();
                    break;
                case 'wechatmp':
                    $this->client = SystemAppsClient::where(['title' => 'wechatmp'])->apps()->find();
                    break;
                case 'admin':
                    $this->client = (object)Config::get('config.wechat_account');
                    $this->client->title = 'admin';
                    break;
                default:
                    $this->client = $this->request->client;
                    break;
            }
            if(empty($this->client) || empty($this->client->appid)){
                abort(11001,'API微信接入配置有误');
            }
            $this->openPlatform = $this->client->app->config['is_open_wechat']??false;
            if($this->openPlatform){
                if(empty($this->client->config)){
                    exitjson(11001,'应用未授权,请先授权');
                }
                $expires_in = time()-$this->client->update_time;
                if($expires_in > 7200){
                    $rel = $this->openPlatform()->refreshAuthorizerToken($this->client->appid,$this->client->config['authorizer_refresh_token']);
                    if(isset($rel['errcode'])){
                        exitjson($rel['errcode'],$rel['errmsg']);
                    }
                    $authorizer = $this->client->config;
                    $authorizer['expires_in']               = $rel['expires_in'];
                    $authorizer['authorizer_access_token']  = $rel['authorizer_access_token'];
                    $authorizer['authorizer_refresh_token'] = $rel['authorizer_refresh_token'];
                    $this->client->update_time  = time();
                    $this->client->save();
                    $this->client->config = $authorizer;
                }
            }else{
                if(empty($this->client->secret)){
                    exitjson(11001,'app_secret未配置');
                }

            }
            return $this;
        } catch (\Exception $e) {
            exitjson(10001,$e->getMessage());
        }
    }

    /**
     * 小程序服务
     * @return void
     */
    public function data(array $data = [],string $type ='api')
    {
        $this->getClient($type);
        try {
            $this->data = $data;
            if($this->openPlatform){
                $app = $this->openPlatform();
                $authorizerAccessToken = new AuthorizerAccessToken($this->client->appid,$app->getComponentAccessToken()->getToken());
                if($this->client->title == 'wechatapp'){
                    $this->api = $app->getMiniApp($authorizerAccessToken);
                }else{
                    $this->api = $app->getOfficialAccount($authorizerAccessToken);
                }
                $account = $app->getAccount();
                if(isset($this->data['component_appid'])){
                    $this->data['component_appid']        = $account->getAppId();
                }
                if(isset($this->data['component_access_token'])){
                    $this->data['component_access_token'] = $authorizerAccessToken->getToken();
                }
            }else{
                $config = [
                    'app_id'  => $this->client->appid,
                    'secret'  => $this->client->secret,
                    'token'   => $this->client->token,
                    'aes_key' => $this->client->aes_key,
                ];
                $config['http']['timeout'] = 5;
                $config['http']['retry']   = true;
                $config['http']['throw']   = false;
                $this->api = $this->client->title == 'wechatapp' ? new MiniApp($config) : new Official($config);
            }
            if(isset($this->data['appid'])){
                $this->data['appid']  = $this->client->appid;
            }
            if(isset($this->data['secret'])){
                $this->data['secret'] = $this->client->secret;
            } 
            return $this;
        } catch (\Exception $e) {
            exitjson(10001,$e->getMessage());
        }
    }
    
    /**
     * 返回实例
     * @return void
     */
    public function new(){
        return $this->api;
    }

    /**
     * POST接口Body快捷入口
     * @param string $uri
     * @return void
     */
    public function postBody(string $uri,bool $getBody = false){
        $this->data = ['body' => $this->data];
        return $this->post($uri,$getBody);
    }

    /**
     * POST接口Json快捷入口
     * @param string $uri
     * @return void
     */
    public function postJson(string $uri,bool $getBody = false){
        $this->data = ['json' => $this->data];
        return $this->post($uri,$getBody);
    }

    /**
     * POST接口xml快捷入口
     * @param string $uri
     * @return void
     */
    public function postXml(string $uri,bool $getBody = false){
        $this->data = ['xml' => $this->data];
        return $this->post($uri,$getBody);
    }

    /**
     * POST接口
     * @return void
     */
    public function post(string $uri,bool $getBody = false)
    {
        $response = $this->api->getClient()->post($uri,$this->data);
        if ($response->isFailed()) {
            return apidata(10001,$response);
        }
        if($getBody){
            return $response;
        }else{
            return apidata($response['errcode']??200,$response['errmsg']??'',$response->toArray());
        }
    }

    /**
     * Get接口
     * @return void
     */
    public function get(string $uri,bool $getBody = false)
    {
        $response = $this->api->getClient()->get($uri,['query' => $this->data]);
        if ($response->isFailed()) {
            return apidata(10001,$response);
        }
        if($getBody){
            return $response;
        }else{
            return apidata($response['errcode']??200,$response['errmsg']??'',$response->toArray());
        }
    }
}