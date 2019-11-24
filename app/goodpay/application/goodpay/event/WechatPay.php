<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 微信小微商户接口
 */
namespace app\goodpay\event;
use app\common\model\MemberMiniapp;
use app\common\model\MemberPayment;
use think\facade\Env;
use sign\Sign;
use util\Util;
use Yurun\Util\HttpRequest;

class WechatPay{


    protected static $config  = [];
    protected static $base_uri                = 'https://api.mch.weixin.qq.com/';   //正式环境
    protected static $uploadmedia             = 'secapi/mch/uploadmedia';           //图片上传API
    protected static $getcertficates          = 'risk/getcertficates';              //获取平台证书
    protected static $submit                  = 'applyment/micro/submit';           //申请入驻
    protected static $getstate                = 'applyment/micro/getstate';        //查看申请状态
    protected static $queryautowithdrawbydate = 'fund/queryautowithdrawbydate';    //查询提现状态
    protected static $reautowithdrawbydate    = 'fund/reautowithdrawbydate';       //重新发起提现
    protected static $modifyarchives          = 'applyment/micro/modifycontactinfo';  //修改联系信息
    protected static $addrecommendconf        = 'secapi/mkt/addrecommendconf';        //小微商户关注功能配置API
    protected static $addsubdevconfig         = 'secapi/mch/addsubdevconfig';         //小微商户开发配置新增支付目录API
    protected static $bindappid               = 'secapi/mch/addsubdevconfig';        //小微商户新增对应APPID关联API
    protected static $querysubdevconfig       = 'secapi/mch/querysubdevconfig';      //小微商户开发配置查询API
    protected static $apiv3key                = 'vcNAOpCO85IHf5uo3U6yhuECranbVV7r';  //需手动配置安全秘钥
    protected static $publickey;  //证书路径

    //Http小微入单基础
    protected static function api(int $miniapp_id,$type = 'text/xml'){
        $config = MemberPayment::config($miniapp_id,'wepay');
        if(empty($config)) return;
        $miniapp = MemberMiniapp::where(['id' => $miniapp_id])->field('miniapp_appid,mp_appid')->find();
        if(empty($miniapp)) return;
        $http = HttpRequest::newSession();
        $config['miniapp_appid'] = $miniapp->miniapp_appid;
        $config['mp_appid']      = $miniapp->mp_appid;
        self::$config    = $config;
        self::$publickey = Env::get('runtime_path').'cert/goodpay'.DS.md5($miniapp_id).'.pem';
        return $http->contentType($type)->accept('application/xml')->sslCert(self::$config['cert_path'])->sslKey(self::$config['key_path']);
    }

    /**
     * 提交小微商户入单
     * @param integer $appid   来源小程序
     * @param integer $params  提交参数
     * @return void
     */
    public static function submit(int $appid, array $params){
        $api = self::api($appid);
        if(empty($api)) return ['code'=>0,'msg'=>'请确认微信支付配置是否有问题'];
        $cart = self::getCertFicates($appid);
        if($cart['code'] == 0){
            return $cart;
        }
        //参数
        $data              = [];
        $data['version']   = '3.0';
        $data['cert_sn']   = $cart['data']['serial_no'];
        $data['mch_id']    = self::$config['mch_id'];
        $data['nonce_str'] = Sign::getRandChar();
        $data['sign_type'] = 'HMAC-SHA256';
        $data['rate']      = '0.6%';
        $args = array_merge($data,$params);
        $cartpen = Util::file_body(self::$publickey);
        if(empty($cartpen)){
            $cartpen = Sign::decryptCiphertext($cart['data'],self::$apiv3key);  
            Util::file_body(self::$publickey,$cartpen);
        }
        $args['id_card_name']   = Sign::publicKeyEncrypt($args['id_card_name'],$cartpen);
        $args['id_card_number'] = Sign::publicKeyEncrypt($args['id_card_number'],$cartpen);
        $args['account_name']   = Sign::publicKeyEncrypt($args['account_name'],$cartpen);
        $args['account_number'] = Sign::publicKeyEncrypt($args['account_number'],$cartpen);
        $args['contact']        = Sign::publicKeyEncrypt($args['contact'],$cartpen);
        $args['contact_phone']  = Sign::publicKeyEncrypt($args['contact_phone'],$cartpen);
        $args['sign']           = Sign::makeSign($args,self::$config['key']);
        $rel =  $api->params(Sign::toXml($args))->post(self::$base_uri.self::$submit)->xml(true);
        if(empty($rel['return_code'])){
            return ['code'=>0,'msg'=>'证书或参数错误'];
        }
        if($rel['return_code'] == 'FAIL'){
            return ['code'=>0,'msg'=>$rel['return_msg']];
        }
        if($rel['result_code'] == 'FAIL'){
            return ['code'=>0,'msg'=>'错误代码：'.$rel['err_code'].'错误代码描述:'.$rel['err_code_des']];
        }
        return ['code'=>200,'msg'=>$rel['return_msg'],'data'=>$rel];      
    }
    /**
     * 绑定支付上APP
     * @param integer $appid
     * @param array $params
     * @return void
     */
    public static function bindAppid(int $appid,array $params){
        $api = self::api($appid);
        if(empty($api)) return ['code'=>0,'msg'=>'请确认微信支付配置是否有问题'];
        $args = [
            'appid'      => self::$config['mp_appid'],   //公众帐号
            'mch_id'     => self::$config['mch_id'],
            'sub_appid'  => self::$config['miniapp_appid'],  //小程序APPID
            'sub_mch_id' => $params['sub_mch_id'],          //小微商户商户号
        ];
        $args['sign'] = Sign::makeSign($args,self::$config['key'],'md5');
        $rel = $api->params(Sign::toXml($args))->post(self::$base_uri.self::$bindappid)->xml(true);
        if(empty($rel['return_code'])){
            return ['code'=>0,'msg'=>'证书或参数错误'];
        }
        if($rel['return_code'] == 'FAIL'){
            return ['code'=>0,'msg'=>$rel['return_msg']];
        }
        if($rel['result_code'] == 'FAIL'){
            return ['code'=>0,'msg'=>'错误代码：'.$rel['err_code'].'错误代码描述:'.$rel['err_code_des']];
        }
        return ['code'=>200,'msg' => $rel['return_msg'],'data'=>'成功绑定'];     
    }

    /**
     * 上传图片到微信服务器
     * @param integer $appid   来源小程序
     * @return void
     */
    public static function getState(int $appid,array $params){
        $api = self::api($appid);
        if(empty($api)){
            return ['code'=>0,'msg'=>'请确认微信支付配置是否有问题'];
        }
        //参数
        $data              = [];
        $data['version']   = '1.0';
        $data['mch_id']    = self::$config['mch_id'];
        $data['nonce_str'] = Sign::getRandChar();
        $data['sign_type'] = 'HMAC-SHA256';
        $args = array_merge($data,$params);
        $args['sign'] = Sign::makeSign($args,self::$config['key']);
        $rel =  $api->params(Sign::toXml($args))->post(self::$base_uri.self::$getstate)->xml(true);
        if(empty($rel['return_code'])){
            return ['code'=>0,'msg'=>'证书或参数错误'];
        }
        if($rel['return_code'] == 'FAIL'){
            return ['code'=>0,'msg'=>$rel['return_msg']];
        }
        if($rel['result_code'] == 'FAIL'){
            return ['code'=>0,'msg'=>'错误代码：'.$rel['err_code'].'错误代码描述:'.$rel['err_code_des']];
        }
        $res['applyment_id']         = $rel['applyment_id'];
        $res['applyment_state']      = $rel['applyment_state'];
        $res['applyment_state_desc'] = $rel['applyment_state_desc'];
        if($rel['applyment_state'] == 'TO_BE_SIGNED'){
            $res['sub_mch_id'] = $rel['sub_mch_id'];
            $res['sign_url']   = $rel['sign_url'];
        }
        if($rel['applyment_state'] == 'FINISH'){
            $res['sub_mch_id'] = $rel['sub_mch_id'];
        }
        if($rel['applyment_state'] == 'REJECTED'){
            $audit_detail= json_decode($rel['audit_detail'],true);
            $res['audit_detail'] = $audit_detail['audit_detail'];
        }
        return ['code'=>200,'msg'=>$rel['return_msg'],'data'=>$res];      
    }
    /**
     * 上传图片到微信服务器
     * @param integer $appid   来源小程序
     * @return void
     */
    public static function uploadMedia(int $appid,string $img){
        $http = self::api($appid,'multipart/form-data');
        if(empty($http)) return ['code'=>0,'msg'=>'请确认微信支付配置是否有问题'];
        $img  = realpath($img);
        $args = [];
        $args['mch_id']      = self::$config['mch_id'];
        $args['media_hash']  = hash_file('md5',$img);
        $args['sign_type']   = 'HMAC-SHA256';
        $args['sign']        = Sign::makeSign($args,self::$config['key']);
        $args['media']       = new \CURLFile($img);
        $header = ["content-type:multipart/form-data"];        
        $rel = Sign::httpsRequest(self::$base_uri.self::$uploadmedia,$args,$header,[self::$config['cert_path'],self::$config['key_path']]);
        if(empty($rel['return_code'])){
            return ['code'=>0,'msg'=>'证书或参数错误'];
        }
        if($rel['return_code'] == 'FAIL'){
            return ['code'=>0,'msg'=>$rel['return_msg']];
        }
        if($rel['result_code'] == 'FAIL'){
            return ['code'=>0,'msg'=>'错误代码：'.$rel['err_code'].'错误代码描述:'.$rel['err_code_des']];
        }
        return ['code'=>200,'msg'=>$rel['return_msg'],'data'=>['media_id' => $rel['media_id']]];
    }

    /**
     * 平台证书序列号
     * @param integer $appid   来源小程序
     * @return void
     */
    public static function getCertFicates(int $appid){
        $http = self::api($appid);
        if(empty($http)) return ['code'=>0,'msg'=>'请确认微信支付配置是否有问题'];
        $data              = [];
        $data['mch_id']    = self::$config['mch_id'];
        $data['nonce_str'] = Sign::getRandChar();
        $data['sign_type'] = 'HMAC-SHA256';
        $data['sign']      = Sign::makeSign($data,self::$config['key']);
        $rel =  $http->params(Sign::toXml($data))->post(self::$base_uri.self::$getcertficates)->xml(true);
        if(empty($rel['return_code'])){
            return ['code'=>0,'msg'=>'证书或参数错误'];
        }
        if($rel['return_code'] == 'FAIL'){
            return ['code'=>0,'msg'=>$rel['return_msg']];
        }
        if($rel['result_code'] == 'FAIL'){
            return ['code'=>0,'msg'=>'错误代码：'.$rel['err_code'].'错误代码描述:'.$rel['err_code_des']];
        }   
        $certificates = json_decode($rel['certificates'],true);
        return ['code'=>200,'msg'=>$rel['return_msg'],'data'=> $certificates['data'][0]];
    }
}