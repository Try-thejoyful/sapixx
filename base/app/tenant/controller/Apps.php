<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * App设置
 */
declare(strict_types=1);


namespace base\app\tenant\controller;

use base\model\SystemApps;
use base\model\SystemAppsClient;
use base\model\SystemAppsConfig;
use EasyWeChat\Pay\Application;
use util\Dir;
use util\Sign;

class Apps extends Common
{
    protected $middlewares = ['base\app\tenant\middleware\Manage'];

    /**
     * About app
     */
    public function index()
    {
        //缺少App上下文(未从Tenant apps入口进入)时给出可读Notice,避免模板/服务层取空属性
        if (empty($this->request->apps)) {
            $this->error('Please enter from the application management portal');
        }
        $this->bread([['name' =>'About app','url'=>(string)url('apps/index')]]);
        $view['lists']     = SystemAppsClient::order('id desc')->apps()->select();
        $view['configs']   = $this->app->configs->version();
        $view['wechatpay'] = SystemAppsConfig::configs('wechatpay', true);
        return view()->assign($view);
    }

    /**
     * 修改MessageMessage
     */
    public function edit()
    {
        //缺少App上下文时给出可读Notice,避免模板取空属性导致白屏
        if (empty($this->request->apps)) {
            $this->error('Please enter from the application management portal');
        }
        if(IS_AJAX && IS_POST) {
            $data = [
                'id'    => $this->request->apps->id,
                'logo'  => $this->request->param('logo/s'),
                'title' => $this->request->param('title/s'),
                'about' => $this->request->param('about/s')
            ];
            $this->validate($data, 'Apps.edit');
            if(empty($data['logo'])) {
                unset($data['logo']);
            }
            SystemApps::update($data);
            return enjson(200, ['url' => (string)url('apps/index')]);
        } else {
            $view['apps'] = $this->request->apps;
            return view()->assign($view);
        }
    }

    /**
     * 接入终端配置
     */
    public function clientConfig()
    {
        $title = $this->request->param('type/s', 'web');
        if(!isset($this->request->app->config['types'][$title])) {
            $this->error('Current app does not support this client type');
        }
        $is_open_wechat = $this->request->app->config['is_open_wechat'] ?: 0;
        if(IS_POST) {
            $param = [
                'appid'   => $this->request->param('appid/s'),
                'token'   => $this->request->param('token/s', 'TOKEN'),
                'aes_key' => $this->request->param('aes_key/s'),
                'secret'  => $this->request->param('secret/s'),
                'title'   => $title,
                'app_id'  => $this->request->apps->app_id,
                'apps_id' => $this->request->apps->id,
            ];
            $this->validate($param, 'Apps.config');
            SystemAppsClient::edit($param);
            return enjson(200, ['url' => (string)url('apps/index')]);
        } else {
            $info = SystemAppsClient::configs($title);
            if($title == 'wechatmp' || $title == 'wechatapp') {
                if($is_open_wechat && empty($info->config)) {
                    return redirect((string)url('wechat/'.$title));
                }
            }
            $this->bread([['name' =>'About app','url'=>(string)url('apps/index')],['name' =>'WeChat Official Account']]);
            $view['info']   = $info;
            $view['logo']   = SystemAppsClient::getTypes($title);
            $view['domain'] = 'App does not provide Web service';
            $view['is_web'] = false;
            if(is_dir(PATH_APP.$this->request->app->appname.DS.'web'.DS.$title)) {
                if(empty($info)) {
                    $view['domain'] = 'Enable Web service after saving configuration';
                } else {
                    $view['is_web'] = true;
                    $view['domain'] = $info->domain ? '//'.$info->domain : (DOMAIN.'web/'.$info->id_code);
                }
            }
            return view()->assign($view);
        }
    }

    /**
    * WeChat Pay配置
    */
    public function configWechatPay()
    {
        if(IS_POST) {
            $param = [
                'is_platform_psp' => $this->request->param('is_platform_psp/d', 0),
                'is_psp'          => $this->request->param('is_psp/d', 0),
                'appid'           => $this->request->param('appid/s'),
                'mchid'           => $this->request->param('mchid/s'),
                'secret'          => $this->request->param('secret/s'),
                'cert'            => $this->request->param('cert/s'),
                'certkey'         => $this->request->param('certkey/s'),
                'secretv3'        => $this->request->param('secretv3/s'),
                'serial_no'       => $this->request->param('serial_no/s'),
                'platform_certs'  => $this->request->param('platform_certs/s')
            ];
            $this->validate($param, 'Apps.wechatpay');
            if($param['is_platform_psp'] && $param['is_psp']) {
                return enjson(403, 'Only one service-provider mode can be enabled');
            }
            $rel = SystemAppsConfig::configs('wechatpay');
            if($rel) {
                $data['id']     = $rel['id'];
                $data['config'] = $param;
                SystemAppsConfig::update($data);
            } else {
                $data['apps_id'] = $this->request->apps->id;
                $data['title']   = 'wechatpay';
                $data['config']  = $param;
                SystemAppsConfig::create($data);
            }
            return enjson(200);
        } else {
            $view['type'] = 'wechatpay';
            $view['info'] = SystemAppsConfig::configs('wechatpay', true);
            $this->bread([['name' =>'About app','url'=>(string)url('apps/index')],['name' =>'WeChat Pay']]);
            return view()->assign($view);
        }
    }

    /**
     * WeChat service provider配置
     */
    public function configWechatSp()
    {
        if(IS_POST) {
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
            $this->validate($param, 'Apps.wechatpay');
            $rel = SystemAppsConfig::configs('wechatsp');
            if($rel) {
                $data['id']     = $rel['id'];
                $data['config'] = $param;
                SystemAppsConfig::update($data);
            } else {
                $data['apps_id'] = $this->request->apps->id;
                $data['title']   = 'wechatsp';
                $data['config']  = $param;
                SystemAppsConfig::create($data);
            }
            return enjson(200);
        } else {
            $view['info'] = SystemAppsConfig::configs('wechatsp', true);
            $view['type'] = 'wechatsp';
            $this->bread([['name' =>'About app','url'=>(string)url('apps/index')],['name' =>'WeChat service provider']]);
            return view()->assign($view);
        }
    }

    /**
     * Alipay配置
     */
    public function configAlipay()
    {
        if(IS_POST) {
            $param = [
                'appid'          => $this->request->param('appid/s'),
                'cert'           => $this->request->param('cert/s'),
                'certkey'        => $this->request->param('certkey/s'),
                'alipaycert'     => $this->request->param('alipaycert/s'),
                'alipayrootcert' => $this->request->param('alipayrootcert/s')
            ];
            $this->validate($param, 'Apps.alipay');
            $rel = SystemAppsConfig::configs('alipay');
            if($rel) {
                $data['id']     = $rel['id'];
                $data['config'] = $param;
                SystemAppsConfig::update($data);
            } else {
                $data['apps_id'] = $this->request->apps->id;
                $data['title']   = 'alipay';
                $data['config']  = $param;
                SystemAppsConfig::create($data);
            }
            return enjson(200);
        } else {
            $view['info'] = SystemAppsConfig::configs('alipay', true);
            $this->bread([['name' =>'About app','url'=>(string)url('apps/index')],['name' =>'Alipay']]);
            return view()->assign($view);
        }
    }

    /**
     * Object storage
     */
    public function configStorage()
    {
        if(IS_POST) {
            $param = [
                'driver'   => $this->request->param('driver/s'),
                'endpoint' => $this->request->param('endpoint/s'),
                'appid'    => $this->request->param('appid/s'),
                'aes_key'  => $this->request->param('aes_key/s'),
                'secret'   => $this->request->param('secret/s'),
                'bucket'   => $this->request->param('bucket/s'),
                'url'      => $this->request->param('url/s')
            ];
            $this->validate($param, 'Apps.storage');
            $rel = SystemAppsConfig::configs('storage');
            if($rel) {
                $data['id']     = $rel['id'];
                $data['config'] = $param;
                SystemAppsConfig::update($data);
            } else {
                $data['apps_id'] = $this->request->apps->id;
                $data['title']   = 'storage';
                $data['config']  = $param;
                SystemAppsConfig::create($data);
            }
            return enjson(200);
        } else {
            $view['info'] = SystemAppsConfig::configs('storage', true);
            $this->bread([['name' =>'About app','url'=>(string)url('apps/index')],['name' =>'Object storage']]);
            return view()->assign($view);
        }
    }

    /**
     * 一键同步证书
     */
    public function getCart()
    {
        $title = $this->request->param('type/s');
        if($title !='wechatsp' && $title != 'wechatpay') {
            return enjson(0, 'Only WeChat Pay certificate sync is supported');
        }
        $rel = SystemAppsConfig::configs($title);
        if(empty($rel)|| empty($rel->config)) {
            return enjson(0, 'Save configuration before syncing certificates');
        }
        $config = $rel->config;
        if (strlen($config['secretv3']??null) != 32) {
            return enjson(0, 'Invalid APIv3 key; length must be 32 bytes');
        }
        if(empty($config['certkey']) || !file_exists(PATH_STORAGE.$config['certkey'])) {
            return enjson(0, 'Payment certificate private key must be uploaded');
        }
        if(empty($config['cert']) || !file_exists(PATH_STORAGE.$config['cert'])) {
            return enjson(0, 'Payment certificate must be uploaded');
        }
        if(!Dir::isDirs(PATH_STORAGE)) {
            return enjson(0, 'Private directory is not writable; contact your provider');
        }
        //AppID
        $client_id = idcode($this->request->apps->id,false).DS;
        //证书目录(如果没有权限自动创建)
        $storage = PATH_STORAGE.DS.$this->request->app->appname.DS.$client_id; 
        if(!Dir::isDirs($storage)) {
            Dir::mkDirs($storage);
        }
        //支付配置
        $setting['mch_id']        = $config['mchid'];
        $setting['secret_key']    = $config['secretv3'];
        $setting['private_key']   = PATH_STORAGE.$config['certkey'];
        $setting['certificate']   = PATH_STORAGE.$config['cert'];
        $setting['http']['throw'] = false;
        $app = new Application($setting);
        $response = $app->getClient()->get('v3/certificates');
        if ($response->isFailed()) {
            return enjson(0, $response['message']);
        }
        if(empty($response['data'][0])) {
            return enjson(0, 'Failed to download platform certificate');
        }
        $data = $response['data'][0];
        $ciphertext = Sign::decryptCiphertext($data, $setting['secret_key']);
        //保存证书
        $serial_no = $data['serial_no'].'.pem';
        if(!Dir::fileBody($storage.$serial_no, $ciphertext)) {
            return enjson(0, 'Failed to save platform certificate; check Private write permission');
        }
        $config['platform_certs'] = DS.$this->request->app->appname.DS.$client_id.$serial_no;
        $config['serial_no']      = $data['serial_no'];
        $rel->config = $config;
        $rel->save();
        return enjson(200, 'WeChat Pay 3.0 platform certificate synced successfully');
    }
}
