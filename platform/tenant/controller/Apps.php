<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 应用设置
 */
namespace platform\tenant\controller;
use base\model\SystemApps;
use base\model\SystemAppsClient;
use base\model\SystemAppsConfig;

class Apps extends Common{

    //初始化
    protected function initialize()
    {
        $apps = app('tenant')->getApps();
        if(empty($apps)){
            $tenant = app('tenant')->getLogin();
            $apps_num = empty($tenant)?0:SystemApps::where(['is_lock' => 0,'tenant_id' =>$tenant->id])->count();
            header('Location:'.($apps_num?(string)url('tenant/account/index'):(string)url('tenant/store/index')));
            exit();
        }
    }

    /**
     * 关于应用
     */
    public function index()
    {
        $view['lists']   = SystemAppsClient::order('id desc')->apps()->select();
        $view['configs'] = $this->app->configs->version();
        $this->bread([['name' =>'关于应用','url'=>(string)url('apps/index')]]);
        return view()->assign($view);
    }

    /**
     * 修改信息信息
     */
    public function edit(){
        if(IS_AJAX){
            $data = [
                'id'    => $this->request->apps->id,
                'logo'  => $this->request->param('logo/s'),
                'title' => $this->request->param('title/s'),
                'about' => $this->request->param('about/s')
            ];
            $this->validate($data,'Apps.edit');
            if(empty($data['logo'])){
                unset($data['logo']);
            }
            SystemApps::update($data);
            return enjson(200,['url' => (string)url('apps/index')]);
        }else{
            return view();
        }
    } 

    /**
     * 接入终端配置
     */
    public function clientConfig(){
        $title = $this->request->param('type/s','web');
        if(!isset($this->request->app->config['types'][$title])){
            $this->error('当前应用,不支持接入终端类型');
        }
        $is_open_wechat = $this->request->app->config['is_open_wechat']?:0;
        if(IS_POST){
            $param = [
                'appid'  => $this->request->param('appid/s'),
                'token'  => $this->request->param('token/s','TOKEN'),
                'aes_key'=> $this->request->param('aes_key/s'),
            ];
            if(!$is_open_wechat){
                $param['secret'] = $this->request->param('secret/s');
            }
            $this->validate($param,$is_open_wechat?'Apps.configOpen':'Apps.config');
            $param['title']   = $title;
            $param['app_id']  = $this->request->apps->app_id;
            $param['apps_id'] = $this->request->apps->id;
            SystemAppsClient::edit($param);
            return enjson(200,['url' => (string)url('apps/index')]);
        }else{
            $info = SystemAppsClient::configs($title);
            if($is_open_wechat && empty($info->config)){
                $this->jump('请先授权应用',(string)url('tenant/wechat/'.$title));
            }
            $this->bread([['name' =>'关于应用','url'=>(string)url('apps/index')],['name' =>'微信公众号']]);
            $view['info']   = $info;
            $view['logo']   = SystemAppsClient::getTypes($title);
            $view['domain'] = '应用未提供Web服务';
            $view['is_web'] = false;
            if(is_dir(PATH_APP.$this->request->app->appname.DS.'web'.DS.$title)){
                if(empty($info)){
                    $view['domain'] = 'Web服务保存配置后开启';
                }else{
                    $view['is_web'] = true;
                    $view['domain'] = $info->domain?'//'.$info->domain:(DAMAIN.'web/'.$info->id_code);
                }
            }
            return view()->assign($view);
        }
    }

     /**
     * 微信支付配置
     */
    public function configWechatPay(){
        if(IS_POST){
            $param = [
                'is_platform_psp' => $this->request->param('is_platform_psp/d',0),
                'is_psp'          => $this->request->param('is_psp/d',0),
                'appid'           => $this->request->param('appid/s'),
                'mchid'           => $this->request->param('mchid/s'),
                'secret'          => $this->request->param('secret/s'),
                'cert'            => $this->request->param('cert/s'),
                'certkey'         => $this->request->param('certkey/s'),
                'secretv3'        => $this->request->param('secretv3/s'),
                'serial_no'       => $this->request->param('serial_no/s'),
                'platform_certs'  => $this->request->param('platform_certs/s')
            ];
            $this->validate($param,'Apps.wechatpay');
            if($param['is_platform_psp'] && $param['is_psp'] ){
                return enjson(403,'服务商模式仅能启用一个');
            }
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
     * 微信服务商配置
     */
    public function configWechatSp(){
        if(IS_POST){
            $param = [
                'appid'          => $this->request->param('appid/s'),
                'mchid'          => $this->request->param('mchid/s'),
                'secret'         => $this->request->param('secret/s'),
                'cert'           => $this->request->param('cert/s'),
                'certkey'        => $this->request->param('certkey/s'),
                'secretv3'       => $this->request->param('secretv3/s'),
                'serial_no'      => $this->request->param('serial_no/s'),
                'platform_certs' => $this->request->param('platform_certs/s')
            ];
            $this->validate($param,'Apps.wechatpay');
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

    /**
     * 对象储存
     */
    public function configStorage(){
        if(IS_POST){
            $param = [
                'driver'   => $this->request->param('driver/s'),
                'endpoint' => $this->request->param('endpoint/s'),
                'appid'    => $this->request->param('appid/s'),
                'aes_key'  => $this->request->param('aes_key/s'),
                'secret'   => $this->request->param('secret/s'),
                'bucket'   => $this->request->param('bucket/s'),
                'url'      => $this->request->param('url/s')
            ];
            $this->validate($param,'Apps.storage');
            $rel = SystemAppsConfig::configs('storage');
            if($rel){
                $data['id']     = $rel['id'];
                $data['config'] = $param;
                SystemAppsConfig::update($data);
            }else{
                $data['apps_id'] = $this->request->apps->id;
                $data['title']   = 'storage';
                $data['config']  = $param;
                SystemAppsConfig::create($data);
            }
            return enjson(200);
        }else{
            $view['info'] = SystemAppsConfig::configs('storage',true);
            $this->bread([['name' =>'关于应用','url'=>(string)url('apps/index')],['name' =>'对象储存']]);
            return view()->assign($view);
        }
    }
}