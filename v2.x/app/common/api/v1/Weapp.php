<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 小程序公共接口
 */
namespace app\common\api\v1;
use app\common\Api;
use app\common\model\SystemUser;
use app\common\model\SystemMemberMiniapp;
use think\facade\Log;
use think\Request;

class Weapp extends Api
{

    /**
     * 小程序登录接口
     * @return void
     */
    public function login(){
        if(IS_POST){
            $data = [
                'code'         => $this->request->param('code/s'),
                'detail'       => $this->request->param('detail/a'),
                'invite_code'  => $this->request->param('invite_code/s',''),
                'official_uid' => $this->request->param('official_uid/s',''),
            ];
            $this->validate($data,'Miniapp.login');
            $rel = app('wechat')->app();
            if(empty($rel)){
                return enjson(403,'应用还没有和微信绑定,禁止登陆');
            }
            $miniapp = $rel->auth->session($data['code']);
            if(!empty($miniapp['errcode'])){
                switch($miniapp['errcode']){
                    case -1:
                        return enjson(403,'微信系统繁忙,稍候再试');
                        break;
                    case 40029:
                        return enjson(403,'CODE无效');
                        break;
                    case 45011:
                        return enjson(403,'频率限制,每个用户每分钟100次');
                        break;
                }
            }
            if(empty($data['detail']['rawData'])){
                return enjson(403,'登录认证失败');
            }
            $userInfo = json_decode(htmlspecialchars_decode($data['detail']['rawData']),true);
            if(empty($userInfo)){
                return enjson(403,'用户登录失败');
            }
            //获取(注册/登录)数据
            $regdata['session_key']  = $miniapp['session_key'];
            $regdata['miniapp_uid']  = $miniapp['openid'];
            $regdata['avatar']       = $userInfo['avatarUrl'];
            $regdata['sex']          = $userInfo['gender']?'男':'女';
            $regdata['nickname']     = app('filter') ->filter_Emoji($userInfo['nickName']) ?? '微信-'.time();
            $regdata['miniapp_id']   = $this->request->weapp->id;
            $regdata['invite_code']  = $data['invite_code'];  //邀请码
            $regdata['official_uid'] = $data['official_uid']; //绑定公众号的OPENID时候用的
            $regdata['wechat_uid']   = empty($miniapp['unionid']) ? '' : $miniapp['unionid'];
            //判断是登录还是注册
            $rel = SystemUser::wechatReg($regdata);
            if(empty($rel)){
                return enjson(403,'用户认证失败');
            }
            //返回信息
            $return_data['token']      = app('api')->createToken($rel->id);
            $return_data['uid']        = $rel->id;
            $return_data['ucode']      = $rel->invite_code;
            $return_data['session_id'] = app('session')->getId();
            return enjson(200,$return_data);
        }else{
            return enjson(403);
        }
    } 

    /**
     * 绑定微信手机号
     * @return void
     */
    public function bindWechatPhone(){
        if (IS_POST) {
            $param['encryptedData'] = $this->request->param('encryptedData');
            $param['iv']            = $this->request->param('iv');
            app('api')->apiSign($param);
            app('api')->checkLogin();
            $user = SystemUser::where(['id' => $this->request->user->id])->find();
            $decryptedData = app('wechat')->app()->encryptor->decryptData($user->session_key,$param['iv'],$param['encryptedData']);
            if(!empty($decryptedData['purePhoneNumber'])){
                $phone = $decryptedData['purePhoneNumber'];
                if ($user->phone_uid == $phone) {
                    return enjson(403,'手机号已绑定');
                }
                $rel = SystemUser::app()->where(['phone_uid' => $phone])->field('id')->count();
                if($rel){
                    return enjson(403,'手机号已被占用');
                }
                $user->phone_uid = $phone;
                if($user->save()) {
                    return enjson(200,'手机号绑定成功',['phone_uid' => $phone]);
                }
                return enjson(403,'手机号绑定失败');
            } 
        }
    }

     /**
     * 获取绑定手机验证码
     * @return void
     */
    public function getBindWechatPhoneSms(){
        if (IS_POST) {
            $param['encryptedData'] = $this->request->param('encryptedData');
            $param['iv']            = $this->request->param('iv');
            app('api')->apiSign($param);
            app('api')->checkLogin();
            $user = SystemUser::where(['id' => $this->request->user->id])->find();
            $decryptedData = app('wechat')->app()->encryptor->decryptData($user->session_key,$param['iv'],$param['encryptedData']);
            if(!empty($decryptedData['purePhoneNumber'])){
                $phone = $decryptedData['purePhoneNumber'];
                if ($user->phone_uid != $phone) {
                    return enjson(403,'手机号验证失败');
                }
                return enjson(200,'成功',app('sms')->code(['phone_id' => $user->phone_uid])['code']);
            }
        }
    }

    /**
     * 小程序文件上传
     */
    public function upload(){
        app('api')->checkLogin();
        if(IS_POST){
            $rel = $this->app->upload->start($this->request->weapp->id);
            return enjson($rel['code'],$rel['msg'],['url' => $rel['data']]);
        }
    }

    /**
     * 生成小程序码(无数量限制)
     * @param [array] $scene  格式的参数
     * @param [string] $page  小程序路径
     * @return void
     */
    public function getUnlimit(array $scene,$page){
        if(IS_DEBUG){
           return self::getQrCode($scene,$page);
        }
        if(IS_POST){
            $filepath = PATH_RES.$this->request->weapp->id.DS.'qrcode'.DS;
            $response = app('wechat')->app()->app_code->getUnlimit(http_build_query($scene),['page' => app('filter')->filter_escape($page)]);
            if ($response instanceof \EasyWeChat\Kernel\Http\StreamResponse) {
                $filename = $response->saveAs($filepath,uuid(3,$this->request->user->id.http_build_query($scene)));
                $path = '/'.str_replace('\\', '/', substr($filepath.$filename,strlen(PATH_PUBLIC)));
                return enjson(200,['url' => $this->request->domain().$path]);
            }
            return enjson(403,'获取小程序码失败');
        }
    } 
  
    /**
     * 生成小程序码二维码(有数量限制)
     * @param [array] $scene  格式的参数
     * @param [string] $page  小程序路径
     * @return void
     */
    public function getQrCode(array $scene,$page){
        if (IS_POST) {
            $filepath = PATH_RES.$this->request->weapp->id.DS.'qrcode'.DS;
            $response = app('wechat')->app()->app_code->getQrCode($page.'?'.http_build_query($scene));
            if ($response instanceof \EasyWeChat\Kernel\Http\StreamResponse) {
                $filename = $response->saveAs($filepath,uuid(3,$this->request->user->id.http_build_query($scene)));
                $path = '/'.str_replace('\\', '/', substr($filepath.$filename, strlen(PATH_PUBLIC)));
                return enjson(200, ['url' => $this->request->domain().$path]);
            }
            return enjson(403,'获取小程序二维码失败');
        }
    } 
}