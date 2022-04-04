<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 微信支付服务
 */
namespace base\logic;
use think\Request;
use think\Service;
use think\facade\Config;
use base\model\SystemAppsConfig;
use EasyWeChat\Pay\Application;

use function DI\string;

class Wepay extends Service{

    protected $request;
    protected $api;
    protected $wechat_sp; //服务商配置
    protected $config; //商户号配置
    protected $type       = 'tencent'; //支付终端(admin是平台充值,不走服务商)
    protected $data       = [];

    public const V3_URI_PREFIXES = [
        '/v3/',
        '/sandbox/v3/',
        '/hk/v3/',
        '/global/v3/',
    ];

    public function __construct(Request $request)
    {
        $this->request  = $request;
    }

     /**
     * 读取配置
     * @return void
     */
    private function getClient($type = 'wecahtapp'){
        try {
            $this->wechat_sp = false;
            if($type == 'admin'){
                $this->config = (object)Config::get('config.wechat_pay');
                $this->config->is_platform_psp = 0;
                $this->config->is_psp = 0;
            }else{
                //读取支付用户的OPENID
                if($this->request->user){
                    abort(11001,'未找到支付用户');
                }
                $this->data['openid'] = $this->request->user->login_id;
                //读取支付配置
                $this->config  = SystemAppsConfig::where(['title' => 'wechatpay'])->field('config,title')->apps()->find();
                if(empty($this->config)){
                    abort(11001,'API微信接入配置有误');
                }
                //读取服务商支付配置
                if($this->config->is_platform_psp == 1){  //平台服务商
                    $this->wechat_sp = (object)Config::get('config.wechat_sp');
                }else{
                    if($this->config->is_psp == 1){ //自助服务商
                        $wechatsp = SystemAppsConfig::where(['title' => 'wechatsp'])->field('config')->apps()->find();
                        if(empty($wechatsp)){
                            abort(11001,'微信支付服务商配置错误');
                        }
                        $this->wechat_sp = (object)$wechatsp->config;
                    }
                }
            }
            $this->data['appid'] = $this->config->appid;
            return $this;
        } catch (\Exception $e) {
            exitjson(10001,$e->getMessage());
        }
    }

    /**
     * 实例化对象并写入配置
     * @return void
     */
    private function setConfig(){
        $config = [
            'mch_id'         => $this->config->mchid,
            'v2_secret_key'  => $this->config->secret,  //V2
            'secret_key'     => $this->config->secretv3 //V3
        ];
        if(is_file($this->config->certkey)){
            $config['private_key'] = $this->config->certkey;
        }
        if(is_file($this->config->cert)){
            $config['certificate'] = $this->config->cert;
        }
        if(is_file($this->config->platform_certs)){
            $config['platform_certs'][] = $this->config->platform_certs;
        }
        $config['http']['throw'] = false;
        $this->api = new Application($config);
        $account = $this->api->getMerchant();
        $this->data['mch_id'] = $account->getMerchantId();
        return $this;
    }
    
    /**
     *  支付终端
     * @return void
     */
    public function client($type = 'admin')
    {
        $this->type = $type;
        return $this;
    }

    /**
     * 返回实例
     * @return void
     */
    public function new(){
        $this->getClient($this->type);
        $this->setConfig();
        return $this->api;
    }

     /**
     * 支付的数据
     * @return void
     */
    public function data(array $data = [])
    {
        $this->getClient($this->type);
        $this->data = array_merge($this->data,$data);
        return $this;
    }

    /**
     *  H5支付
     * @return void
     */
    public function fee(float $fee)
    {
        $this->data['total_fee'] = $fee*100;
        return $this;
    }

    /**
     * 公众号小程序
       * @return void
     */
    public function jsapi(string $notify_url)
    {
        $this->data['trade_type'] = 'JSAPI';
        $this->data['notify_url'] = $notify_url;
        return $this;
    }

    /**
     * APP支付
       * @return void
     */
    public function app(string $notify_url)
    {
        $this->data['trade_type'] = 'APP';
        $this->data['notify_url'] = $notify_url;
        return $this;
    }

    /**
     * 扫一扫
     * @return void
     */
    public function native(string $notify_url)
    {
        $this->data['trade_type'] = 'NATIVE';
        $this->data['notify_url'] = $notify_url;
        return $this;
    }

    /**
     *  H5支付
     * @return void
     */
    public function h5(string $notify_url)
    {
        $this->data['trade_type'] = 'MWEB';
        $this->data['notify_url'] = $notify_url;
        return $this;
    }

    /**
     *  通知的网址
     * @return void
     */
    public function notify(string $notify_url)
    {
        $this->data['notify_url'] = $notify_url;
        return $this;
    }

    /**
     * POST接口xml快捷入口
     * @param string $uri
     * @return void
     */
    public function postXml(string $uri){
        $this->setConfig();
        if($this->isV3Request($uri) && $this->wechat_sp){
            $this->data['sp_appid']  = $this->wechat_sp->appid;
            $this->data['sp_mchid']  = $this->wechat_sp->mchid;
            $this->data['sub_appid'] = $this->config->appid;
            $this->data['sub_mchid'] = $this->config->mchid;
        }
        $this->data = ['xml' => $this->data];
        return $this->post($uri);
    }

    /**
     * POST接口Json快捷入口
     * @param string $uri
     * @return void
     */
    public function postJson(string $uri){
        $this->setConfig();
        if($this->isV3Request($uri)){
            if(isset($this->data['total_fee'])){
                $this->data['amount']['total'] = (int)$this->data['total_fee'];
                unset($this->data['total_fee']);
            }
            $this->data['mchid'] = (string)$this->data['mch_id'];
            unset($this->data['mch_id']);
        }
        if($this->isV3Request($uri) && $this->wechat_sp){
            $this->data['appid']      = $this->wechat_sp->appid;
            $this->data['mch_id']     = $this->wechat_sp->mchid;
            $this->data['sub_appid']  = $this->config->appid;
            $this->data['sub_mch_id'] = $this->config->mchid;
        }
        $this->data = ['json' => $this->data];
        return $this->post($uri);
    }

    /**
     * POST接口快捷入口
     * @param string $uri
     * @return void
     */
    public function post(string $uri){
        $response = $this->api->getClient()->post($uri,$this->data);
        if ($response->isFailed()) {
            return exitjson(10001,$response['return_msg']??$response['message']);
        }
        return $response;
    }

    /**
     * 判断是否V3接口
     *
     * @param string $url
     * @return boolean
     */
    protected function isV3Request(string $url): bool
    {
        foreach (self::V3_URI_PREFIXES as $prefix) {
            if (\str_starts_with('/'.ltrim($url,'/'), $prefix)) {
                return true;
            }
        }
        return false;
    }
}