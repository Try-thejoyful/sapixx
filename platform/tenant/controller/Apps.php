<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 应用设置
 */
namespace platform\tenant\controller;
use base\model\SystemApps;
use base\model\SystemAppsClient;
use base\model\SystemAppsConfig;

class Apps extends Common{

    /**
     * 关于应用
     */
    public function index()
    {
        if(!$this->request->apps){
            return redirect((string)url('tenant/store/index'));
        }
        $view['lists']   = SystemAppsClient::where(['apps_id'=>$this->request->apps->id])->order('id desc')->select();
        $view['configs'] = $this->app->configs->version();
        $this->bread([['name' =>'关于应用','url'=>(string)url('apps/index')]]);
        return view()->assign($view);
    }

    /**
     * 修改登录手机号
     */
    public function edit(){
        if(IS_AJAX){
            $param = [
                'title'    => $this->request->param('title/s'),
                'about'    => $this->request->param('about/s')
            ];
            $this->validate($param,'Apps.edit');
            $data['id']        = $this->request->apps->id;
            $data['title']     = $param['title'];
            $data['about']     = $param['about'];
            SystemApps::update($data);
            return enjson(200,['url' => (string)url('apps/index')]);
        }else{
            return view();
        }
    } 

    /**
     * 微信公众号配置
     */
    public function apiWechatMp(){
        $title = 'wechatmp';
        if(IS_POST){
            $param = [
                'appid'  => $this->request->param('appid/s'),
                'secret' => $this->request->param('secret/s'),
                'token'  => $this->request->param('token/s','TOKEN'),
            ];
            $this->validate($param,'Apps.config');
            $param['title']   = $title;
            $param['app_id']  = $this->request->apps->app_id;
            $param['apps_id'] = $this->request->apps->id;
            SystemAppsClient::edit($param);
            return enjson(200,['url' => (string)url('apps/index')]);
        }else{
            $view['info']       = SystemAppsClient::configs($title);
            $this->bread([['name' =>'关于应用','url'=>(string)url('apps/index')],['name' =>'微信公众号']]);
            return view()->assign($view);
        }
    }

    /**
     * 小程序配置
     */
    public function apiWechatApp(){
        $title = 'wechatapp';
        if(IS_POST){
            $param = [
                'appid'  => $this->request->param('appid/s'),
                'secret' => $this->request->param('secret/s'),
                'token'  => $this->request->param('token/s','TOKEN'),
            ];
            $this->validate($param,'Apps.config');
            $param['title']   = $title;
            $param['app_id']  = $this->request->apps->app_id;
            $param['apps_id'] = $this->request->apps->id;
            SystemAppsClient::edit($param);
            return enjson(200,['url' => (string)url('apps/index')]);
        }else{
            $view['info'] = SystemAppsClient::configs($title);
            $this->bread([['name' =>'关于应用','url'=>(string)url('apps/index')],['name' =>'微信小程序']]);
            return view()->assign($view);
        }
    }

     /**
     * 配置微信支付
     */
    public function configWechatPay(){
        if(IS_POST){
            $param = [
                'is_psp'  => $this->request->param('is_psp/d',0),
                'appid'   => $this->request->param('appid/s'),
                'mchid'   => $this->request->param('mchid/s'),
                'secret'  => $this->request->param('secret/s'),
                'cert'    => $this->request->param('cert/s'),
                'certkey' => $this->request->param('certkey/s')
            ];
            $this->validate($param,'Apps.payment');
            $rel = SystemAppsConfig::configs('wechatpay');
            if($rel){
                $data['id']     = $rel['id'];
                $data['config'] = $param;
                SystemAppsConfig::update($data);
            }else{
                $data['apps_id'] = $this->request->apps->id;
                $data['title']   = 'wechatpay';
                $data['config']  = $param;
                SystemAppsConfig::create($data);
            }
            return enjson(200);
        }else{
            $view['info'] = SystemAppsConfig::configs('wechatpay',true);
            $this->bread([['name' =>'关于应用','url'=>(string)url('apps/index')],['name' =>'微信支付']]);
            return view()->assign($view);
        }
    }

    /**
     * 配置服务商
     */
    public function configWechatSp(){
        if(IS_POST){
            $param = [
                'appid'    => $this->request->param('appid/s'),
                'mchid'    => $this->request->param('mchid/s'),
                'secret'   => $this->request->param('secret/s'),
                'secretv3' => $this->request->param('secretv3/s'),
                'cert_id'  => $this->request->param('cert_id/s'),
                'cert'     => $this->request->param('cert/s'),
                'certkey'  => $this->request->param('certkey/s')
            ];
            $this->validate($param,'Apps.payment');
            $rel = SystemAppsConfig::configs('wechatsp');
            if($rel){
                $data['id']     = $rel['id'];
                $data['config'] = $param;
                SystemAppsConfig::update($data);
            }else{
                $data['apps_id'] = $this->request->apps->id;
                $data['title']   = 'wechatsp';
                $data['config']  = $param;
                SystemAppsConfig::create($data);
            }
            return enjson(200);
        }else{
            $view['info'] = SystemAppsConfig::configs('wechatsp',true);
            $this->bread([['name' =>'关于应用','url'=>(string)url('apps/index')],['name' =>'微信服务商']]);
            return view()->assign($view);
        }
    }

    /**
     * 支付宝配置
     */
    public function configAlipay(){
        if(IS_POST){
            $param = [
                'appid'          => $this->request->param('appid/s'),
                'cert'           => $this->request->param('cert/s'),
                'certkey'        => $this->request->param('certkey/s'),
                'alipaycert'     => $this->request->param('alipaycert/s'),
                'alipayrootcert' => $this->request->param('alipayrootcert/s')
            ];
            $this->validate($param,'Apps.alipay');
            $rel = SystemAppsConfig::configs('alipay');
            if($rel){
                $data['id']     = $rel['id'];
                $data['config'] = $param;
                SystemAppsConfig::update($data);
            }else{
                $data['apps_id'] = $this->request->apps->id;
                $data['title']   = 'alipay';
                $data['config']  = $param;
                SystemAppsConfig::create($data);
            }
            return enjson(200);
        }else{
            $view['info'] = SystemAppsConfig::configs('alipay',true);
            $this->bread([['name' =>'关于应用','url'=>(string)url('apps/index')],['name' =>'支付宝']]);
            return view()->assign($view);
        }
    }    
}