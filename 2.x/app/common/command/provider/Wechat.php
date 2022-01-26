<?php
/**
 * @copyright   Copyright (c) 2018 https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 微信服务
 */
namespace app\common\command\provider;
use app\common\model\SystemMemberMiniapp;
use app\common\model\SystemMemberPayment;
use app\common\model\SystemMemberMiniappToken;
use think\Request;
use EasyWeChat\Factory;
use Exception;

class Wechat
{
    protected $request;
    protected $order     = ['trade_type' => 'JSAPI'];
    protected $jsApiList = ["checkJsApi","invokeMiniProgramAPI","launchMiniProgram","hideMenuItems",'showMenuItems','hideAllNonBaseMenuItem','showAllNonBaseMenuItem','scanQRCode',"onMenuShareTimeline","onMenuShareAppMessage","closeWindow","getNetworkType","previewImage","onVoiceRecordEnd","onVoicePlayEnd",'chooseWXPay','chooseCard','openCard','addCard','openAddress','chooseImage','previewImage','uploadImage','downloadImage','getLocalImgData'];
    protected $weapp_id  = 0;
    protected $platform  = false;
    protected $config    = [];

    public function __construct(Request $request,$weapp_id = 0)
    {
        $this->request   = $request;
        $this->config    = app('config')->get('config');
        $this->weapp_id  = $weapp_id ?: ($this->request->weapp->id ?? 0);
    }

     /**
     * 微信开放平台配置 https://open.weixin.qq.com
     * @return void
     */
    public function open(){
        return Factory::openPlatform($this->config['we_open']);
    }

    /**
     * 是否是总后台配置信息
     * @param boolean $platform
     */
    public function platform(bool $platform = true){
        $this->platform  = $platform;
        return $this;
    }

    /**
     * 编译生成JSSDK配置
     * @param array $jsApiList
     */
    public function jsApiList($jsApiList = []){
        $jsApiList = $jsApiList ?: $this->$jsApiList;
        return self::app()->jssdk->buildConfig($jsApiList,false);
    }

    /**
     * 公众号
     * @return void
     */
    public function mp(bool $platform = false)
    {
        self::platform($platform); //是否平台
        if($this->platform  == true){
            return Factory::officialAccount($this->config['we_account']);
        }
        if($this->weapp_id){
            $weapp = SystemMemberMiniapp::where(['id' => $weapp_id])->find();
            if(empty($weapp) || empty($weapp->mp_appid)){
                return false;
            }
            if($weapp->miniapp->is_openapp){
                return Factory::officialAccount(['app_id' => $weapp->mp_appid,'secret' => $weapp->mp_secret,'token' => $weapp->mp_token,'aes_key' => $weapp->mp_aes_key]);
            }else{
                $refreshToken = SystemMemberMiniappToken::refreshToken($weapp->id,$weapp->mp_appid);
                if(!$refreshToken){
                    return false;
                }
                return self::open()->officialAccount($weapp->mp_appid,$refreshToken['refreshToken']);
            }
        }
    }

    /**
     * 小程序服务
     * @return void
     */
    public function app()
    {
        $weapp = SystemMemberMiniapp::where(['id' => $this->weapp_id])->find();
        if(empty($weapp) || empty($weapp->miniapp_appid)){
            return false;
        }
        if($weapp->miniapp->is_openapp){
            return Factory::miniProgram(['app_id' => $weapp->miniapp_appid,'secret' => $weapp->miniapp_secret]);
        }else{
            $refreshToken = SystemMemberMiniappToken::refreshToken($weapp->id,$weapp->miniapp_appid);
            if(!$refreshToken){
                return false;
            }
            return self::open()->miniProgram($weapp->miniapp_appid,$refreshToken['refreshToken']);
        }
    }

    /**
     * 以下是支付服务
     * ##############################################
     * 生成订单号
     * @param string $order
     * @return void
     */
    public function orderNo(string $order_no = ''){
        $this->order['out_trade_no'] =  $order_no;
        return $this;
    }

    /**
     * 支付回调网址
     * @param string $url
     * @return void
     */
    public function notifyUrl(string $url){
        $this->order['notify_url'] =  $url;
        return $this;
    } 

    /**
     * 买单金额
     * @param float $money 元
     * @return void
     */
    public function amount(float $amount){
        $this->order['total_fee'] =  $amount*100;
        return $this;
    } 

    /**
     * 发起支付的OPNDID
     */
    public function openid(string $openid){
        $this->order['openid'] =  $openid;
        return $this;
    }
    
    /**
     * 发起支付内容说明
     */
    public function body(string $body){
        $this->order['body'] =  $body;
        return $this;
    }

    /**
     * 是否服务商
     */
    public function isp(string $mchid){
        $this->order['sub_mchid'] =  $mchid;
        return $this;
    }

    /**
     * 微信支付统一下单参数
     * mchid //商户号（空是正常支付,不为空是微信服务商模式支付）（非必填）
     */
    public function order(array $data){
        $this->order  = array_merge($this->order,$data);
        return $this;
    }

    /**
     * 通知处理
     * @param integer $weapp_id
     * @param boolean $weapp
     * @return void
     */
    public function notify($callback,bool $is_weapp = true){
        try{
            event('SuccessPay',$this->order); 
            $response = self::wepay($is_weapp)->handlePaidNotify($callback);
            return $response->send();
        }catch (Exception $e) {
            exitjson(403,$e->getMessage());
        }
    }

    /**
     * 支付
     * @return void
     */
    public function payment(bool $is_weapp = true)
    {
        try{
            if($this->order['trade_type'] == 'JSAPI' && empty($this->order['openid'])){
                exitjson(403,'JSAPI模式下,缺少openid参数');
            }
            event('StartPay',$this->order); 
            $wechat = self::wepay($is_weapp);
            $result = $wechat->order->unify($this->order);
            if($result['return_code'] == 'SUCCESS')
            {
                if($result['result_code'] == 'SUCCESS')
                {
                    event('EndPay',$this->order); 
                    if($this->order['trade_type'] == 'JSAPI')
                    {
                        return $wechat->jssdk->sdkConfig($result['prepay_id']);
                    }else{
                        return $result;
                    }
                }else{
                    exitjson(403,$result['err_code_des']);
                }
            }else{
                exitjson(403,$result['return_msg']);
            }
        }catch (Exception $e) {
            exitjson(403,$e->getMessage());
        }
    }
    
    /**
     * 小程序发起支付类型
     * @return void
     */
    public function wepay(bool $is_weapp = true)
    {
        try{
            //平台发起支付
            if($this->platform  == true){
                return Factory::payment($this->config['we_pay']);
            }
            //应用发起支付
            if($this->weapp_id){
                $config = SystemMemberPayment::config($this->weapp_id);
                if(empty($config)){
                    exitjson(403,'请确认微信支付配置是否有问题');
                }
                $weapp = SystemMemberMiniapp::field('miniapp_appid,mp_appid,is_psp,psp_appid')->where(['id' => $this->weapp_id])->find();
                if(empty($is_weapp)){
                    if(empty($weapp->mp_appid)){
                        exitjson(403,'未开通公众号支付');
                    }
                    $config['app_id'] = $weapp->mp_appid;
                }else{
                    if(empty($weapp->miniapp_appid)){
                        exitjson(403,'未开通小程序支付');
                    }
                    $config['app_id'] = $weapp->miniapp_appid;
                }
                if(empty($this->order['sub_mchid'])){
                    return Factory::payment($config);
                }else{
                    if($weapp->is_psp && empty($weapp->psp_appid)){
                        exitjson(403,'未配置服务商APPID');
                    }
                    $config['app_id'] = $weapp->psp_appid;
                    return Factory::payment($config)->setSubMerchant($this->order['sub_mchid'],empty($is_weapp) ? $weapp->mp_appid : $weapp->miniapp_appid);
                }
            }
            exitjson(403,'未找到支付发起支付的应用');
        }catch (Exception $e) {
            exitjson(403,$e->getMessage());
        }
    }
}