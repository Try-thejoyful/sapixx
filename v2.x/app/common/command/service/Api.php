<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * API中间件
 */
namespace app\common\command\service;
use think\Request;
use think\facade\Cookie;
use think\facade\Session;
use app\common\model\SystemUser;

class Api{
    
    const user_cookie_name = 'sapixx_user';
    const user_cookie_key  = 'sapixx#com@rXtvCz4E75Ai';  //加密秘钥


    /** 
     * @var Request 
    */
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

     /**
     * 接口鉴权
     * @param mixed   $var 签名验证的参数
     * @return array
     */
    public function apiSign($param = [])
    {
        if(!IS_DEBUG){
            header('content-type:application/json');
            $sign      = $this->request->param('sign/s');      //获取签名
            $timestamp = $this->request->param('timestamp/s'); //获取时间戳 
            if(empty($sign) && empty($timestamp)){
                exit(json_encode(['code'=>403,'msg' =>'缺少sign或timestamp参数']));
            }else{
                $secret_id  = $this->request->weapp->service_id;
                $secret_key = $this->request->weapp->secret_key;
                if(empty($secret_id) && empty($secret_key)){
                    exit(json_encode(['code'=>403,'msg' =>'缺少secret_id或secret_key钥匙']));
                }else{
                    $param['sign']       = $sign;
                    $param['timestamp']  = $timestamp;
                    $param['secret_key'] = $secret_key;
                    if(time() - $timestamp > 300){ //大于5分钟
                        exit(json_encode(['code'=>403,'msg' =>'接口请求超时']));
                    }
                    if(app('sign')->makeSign($param,$secret_id,'md5') == $sign){
                        return;
                    }else{
                        exit(json_encode(['code'=>403,'msg' =>'请求参数签名不正确']));
                    }
                }
            }
        }
        return;
    }

    /**
     * ##########################################
     * 判断管理员是否登录
     * @access public
     * @return boolean
     */
    public function getLogin(){
        if(Cookie::has(self::user_cookie_name)){
           $member_id = app('strcode')->deCode(Cookie::get(self::user_cookie_name),self::user_cookie_key);
           if($member_id){
               return SystemMember::where(['id' => $member_id,'is_lock' => 0])->find();
           }
       }
       return false;
   }
   
   /**
    * 登录后台管理Session
    * @access public
    */
    public function setLogin($uid):void
    {
       Cookie::set(self::user_cookie_name,app('strcode')->enCode($uid,self::user_cookie_key),3600);
       Cookie::save();
    }

    /**
    * 退出后台管理Session
    * @access public
    */
    public function clearLogin():void
    {
        Cookie::delete(self::user_cookie_name);
        Cookie::save();
    }

    /**
     * #######################################
     * 生成小程序用户认证的token
     * @param $openid
     * @return string
     */
    public function createToken(int $uid){
        $data['service_id'] = $this->request->weapp->service_id;
        $data['id']         = $uid;
        return app('strcode')->enCode(json_encode($data),$this->request->weapp->secret_key);
    }

    /**
     * 验证用户认证的token
     * @param $openid
     * @return string
     */
    public function checkToken(){
        $header = $this->request->header();
        if(empty($header['token'])){
            return false;
        }
        $data = app('strcode')->deCode($header['token'],$this->request->weapp->secret_key);
        if(empty($data)){
            return false;
        }
        return SystemUser::where(['id' => json_decode($data)->id])->find();
    }

    /**
     * 如果未登陆直接返回错误码,
     * @param $openid
     * @return string
     */
    public function checkLogin(){
        if(!$this->checkToken()){
            exit(json_encode(['code'=>401,'msg' =>'未登录']));
        }
    }
}