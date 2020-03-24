<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 站点设置
 */
namespace app\system\controller\admin;
use app\common\controller\Admin;
use app\common\model\ConfigApis;
use app\common\model\ConfigWeb;
use app\system\model\MemberCloudProduct;
use think\facade\Request;
use app\common\model\Miniapp;
class Setting extends Admin{

    public function initialize() {
        parent::initialize();
    }

    /**
     * 站点管理
     */
    public function webConfig() {
        if(request()->isAjax()){
            $data = [
                'name'        => $this->request->param('name/s'),
                'title'       => $this->request->param('title/s'),
                'url'         => $this->request->param('url/s'),
                'logo'        => $this->request->param('logo/s'),
                'keywords'    => $this->request->param('keywords/s'),
                'description' => $this->request->param('description/s'),
                'icp'         => $this->request->param('icp/s'),
                'contacts'    => $this->request->param('contacts/s'),
                'address'     => $this->request->param('address/s'),
            ];
            $validate = $this->validate($data,'config.web');
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $config = ConfigWeb::where(['id' => 1])->find();
            if($config){
                $result = ConfigWeb::where(['id' => 1])->update($data);
            }else{
                $result = ConfigWeb::create($data);
            }
            if($result){
                return json(['code'=>200,'data' => ['url' => url('system/admin.setting/webConfig')],'msg'=>'操作成功']);
            }else{
                return json(['code'=>0,'msg'=>'操作失败']);
            }
        }else{
            $view['pathMaps']  = [['name' => '站点配置','url' => url("system/admin.setting/webConfig")]];
            $view['info']  = ConfigWeb::config();
            return view()->assign($view);
        }
    }

    /**
     * 微信支付配置
     */
    public function wechatPay(){
        $apiname = 'wepay';
        if(request()->isPost()){    
            $data = [
                'app_id'    => $this->request->param('app_id/s'),
                'mch_id'    => $this->request->param('mch_id/s'),
                'key'       => $this->request->param('key/s'),
                'cert_path' => $this->request->param('cert_path/s'),
                'key_path'  => $this->request->param('key_path/s'),
            ];
            $validate = $this->validate($data,'Config.'.$apiname);
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $result  = ConfigApis::edit($apiname,$data);
            if($result){
                return json(['code'=>200,'msg'=>'操作成功','url'=>url('system/admin.setting/wechatPay')]);
            }else{
                return json(['code'=>0,'msg'=>'操作失败']);
            }
        }else{
            $view['info']      = ConfigApis::config($apiname);
            $view['pathMaps']  = [['name' => '微信支付配置','url' => url("system/admin.setting/wechatPay")]];
            return view()->assign($view); 
        }
    }
 
    /**
     * 微信接口配置
     */
    public function wechatOpenLogin() {
        $apiname = 'wechatlogin';
        if(request()->isPost()){
            $data = [
                'app_id'  => $this->request->param('app_id/s'),
                'secret'  => $this->request->param('secret/s'),
            ];
            $validate = $this->validate($data,'Config.'.$apiname);
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $result  = ConfigApis::edit($apiname,$data);
            if($result){
                return json(['code'=>200,'msg'=>'操作成功','url'=>url('system/admin.setting/wechatopenlogin')]);
            }else{
                return json(['code'=>0,'msg'=>'操作失败']);
            }
        }else{
            $view['info']      = ConfigApis::config($apiname);
            $view['pathMaps']  = [['name' => '扫码登录','url' => url("system/admin.setting/wechatopenlogin")]];
            return view()->assign($view); 
        }
    }

    /**
     * 云市场
     */
    public function wechatCloud() {
        $apiname = 'wechatcloud';
        if(request()->isPost()){
            $data = [
                'app_id'     => $this->request->param('app_id/s'),
                'secret_id'  => $this->request->param('secret_id/s'),
                'secret_key' => $this->request->param('secret_key/s'),
                'encry_key'  => $this->request->param('encry_key/s'),
                'token'      => $this->request->param('token/s'),
            ];
            $validate = $this->validate($data,'Config.'.$apiname);
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $result  = ConfigApis::edit($apiname,$data);
            if($result){
                return json(['code'=>200,'msg'=>'操作成功','url'=>url('system/admin.setting/wechatCloud')]);
            }else{
                return json(['code'=>0,'msg'=>'操作失败']);
            }
        }else{
            $view['info']      = ConfigApis::config($apiname);
            $view['pathMaps']  = [['name' => '云市场','url' => url("system/admin.setting/wechatCloud")]];
            return view()->assign($view);
        }
    }


    /**
     * 微信开放平台
     */
    public function wechatOpen() {
        $apiname = 'wechatopen';
        if(request()->isPost()){    
            $data = [
                'app_id'  => $this->request->param('app_id/s'),
                'secret'  => $this->request->param('secret/s'),
                'token'   => $this->request->param('token/s'),
                'aes_key' => $this->request->param('aes_key/s'),
            ];
            $validate = $this->validate($data,'Config.'.$apiname);
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $result  = ConfigApis::edit($apiname,$data);
            if($result){
                return json(['code'=>200,'msg'=>'操作成功','url'=>url('system/admin.setting/wechatOpen')]);
            }else{
                return json(['code'=>0,'msg'=>'操作失败']);
            }
        }else{
            $view['info']      = ConfigApis::config($apiname);
            $view['pathMaps']  = [['name' => '开放平台配置','url' => url("system/admin.setting/wechatOpen")]];
            return view()->assign($view); 
        }
    }


    /**
     * 阿里短信接口配置
     */
    public function aliSms() {
        $apiname = 'alisms';
        if(request()->isPost()){
            $data = [
                'aes_key'   => $this->request->param('aes_key/s'),
                'secret'    => $this->request->param('secret/s'),
                'sign_name' => $this->request->param('sign_name/s'),
                'tpl_id'    => $this->request->param('tpl_id/s'),
                'price'     => $this->request->param('price/s'),
            ];
            $validate = $this->validate($data,'Config.'.$apiname);
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $result  = ConfigApis::edit($apiname,$data);
            if($result){
                return json(['code'=>200,'msg'=>'操作成功','url'=>url('system/admin.setting/aliSms')]);
            }else{
                return json(['code'=>0,'msg'=>'操作失败']);
            }
        }else{
            $view['info']      = ConfigApis::config($apiname);
            $view['pathMaps']  = [['name' => '短信模板','url' => url("system/admin.setting/aliSms")]];
            return view()->assign($view); 
        }
    }

    /**
     * 阿里短信接口配置
     */
    public function aliApi() {
        $apiname = 'aliapi';
        if(request()->isPost()){
            $data = [
                'appcode' => Request::param('appcode/s'),
                'price'   => $this->request->param('price/s'),
            ];
            $validate = $this->validate($data,'Config.'.$apiname);
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $result  = ConfigApis::edit($apiname,$data);
            if($result){
                return json(['code'=>200,'msg'=>'操作成功','url'=>url('system/admin.setting/aliApi')]);
            }else{
                return json(['code'=>0,'msg'=>'操作失败']);
            }
        }else{
            $view['info']      = ConfigApis::config($apiname);
            $view['pathMaps']  = [['name' => '短信模板','url' => url("system/admin.setting/aliApi")]];
            return view()->assign($view); 
        }
    }
}