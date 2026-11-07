<?php

/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 微信公众号和小程序服务
 */

declare(strict_types=1);

namespace base\logic;

use base\model\SystemAppsClient;
use EasyWeChat\MiniApp\Application as MiniApp;
use EasyWeChat\OfficialAccount\Application as Official;
use EasyWeChat\OpenPlatform\Application as OpenPlatform;
use EasyWeChat\OpenPlatform\AuthorizerAccessToken;
use think\facade\Config;
use think\Request;
use think\Service;

class Wechat extends Service
{
    protected Request $request;
    protected object $api;
    protected object $config; //开发平台配置
    protected object $client; //租户应用配置
    protected bool $openPlatform = false;
    protected string $type       = 'api';
    protected array $data        = [];

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * 开放平台实例
     * @return object
     */
    public function openPlatform()
    {
        try {
            $wechat_open               = Config::get('config.wechat_open');
            $config['app_id']          = $wechat_open['app_id'];
            $config['secret']          = $wechat_open['secret'];
            $config['token']           = $wechat_open['token'];
            $config['aes_key']         = $wechat_open['aes_key'];
            $config['http']['timeout'] = 5.0;
            $config['http']['retry']   = true;
            $config['http']['throw']   = false;
            return new OpenPlatform($config);
        } catch (\Exception $e) {
            abort(11003, $e->getMessage());
        }
    }

    /**
     * 开放平台接入测试实例
     * @param boolean $is_officialAccess(是小程序还是公众号)
     * @param string|null $appid
     */
    public function testOpenPlatform($is_officialAccess = false, ?string $appid = null)
    {
        try {
            $app                   = $this->openPlatform();
            $authorizerAccessToken = new AuthorizerAccessToken($appid, $app->getComponentAccessToken()->getToken());
            if ($is_officialAccess) {
                return $app->getOfficialAccountWithAccessToken($appid, $authorizerAccessToken)->getServer();
            } else {
                return $app->getMiniAppWithAccessToken($appid, $authorizerAccessToken)->getServer();
            }
        } catch (\Exception $e) {
            abort(11003, $e->getMessage());
        }
    }

    /**
     * 读取配置
     */
    private function getClient()
    {
        try {
            switch ($this->type) {
                case 'wechatapp':
                    $this->client = SystemAppsClient::where(['title' => 'wechatapp'])->apps()->find();
                    break;
                case 'wechatmp':
                    $this->client = SystemAppsClient::where(['title' => 'wechatmp'])->apps()->find();
                    break;
                case 'admin':
                    $this->client        = (object) Config::get('config.wechat_account');
                    $this->client->title = 'admin';
                    break;
                default:
                    $this->client = $this->request->client;
                    break;
            }
            if (empty($this->client) || empty($this->client->appid)) {
                abort(11001, 'API微信接入配置有误');
            }
            $this->openPlatform = !empty($this->client->app) && !empty($this->client->app->config['is_open_wechat']);
            if ($this->openPlatform) {
                if (empty($this->client->config)) {
                    abort(11001, '应用未授权,请先授权');
                }
                //判断是否更新authorizer_access_token
                if (time() - $this->client->update_time >= 7000) {
                    $response                               = $this->openPlatform()->refreshAuthorizerToken($this->client->appid, $this->client->config['authorizer_refresh_token']);
                    $authorizer                             = $this->client->config;
                    $authorizer['expires_in']               = $response['expires_in'];
                    $authorizer['authorizer_access_token']  = $response['authorizer_access_token'];
                    $authorizer['authorizer_refresh_token'] = $response['authorizer_refresh_token'];
                    $this->client->update_time              = time();
                    $this->client->config                   = $authorizer;
                    $this->client->save();
                }
            } else {
                if (empty($this->client->secret)) {
                    abort(11001, 'app_secret未配置');
                }
            }
            return $this;
        } catch (\Exception $e) {
            abort(10001, $e->getMessage());
        }
    }

    /**
     * 实例化对象并写入配置
     */
    private function setConfig()
    {
        // 获取微信客户端实例
        $this->getClient();
        try {
            if ($this->openPlatform) {
                $app = $this->openPlatform();
                if ($this->client->title == 'wechatapp') {
                    $this->api = $app->getMiniAppWithAccessToken($this->client->appid, $this->client->config['authorizer_access_token']);
                } else {
                    $this->api = $app->getOfficialAccountWithAccessToken($this->client->appid, $this->client->config['authorizer_access_token']);
                }
            } else {
                $config['app_id']                  = $this->client->appid;
                $config['secret']                  = $this->client->secret;
                $config['token']                   = $this->client->token;
                $config['aes_key']                 = $this->client->aes_key;
                $config['use_stable_access_token'] = true; //使用稳定access_token
                $config['http']['timeout']         = 5.0;
                $config['http']['retry']           = true;
                $config['http']['throw']           = false;
                if ($this->client->title == 'wechatapp') {
                    $this->api = new MiniApp($config);
                } else {
                    $this->api = new Official($config);
                }
            }
            return $this;
        } catch (\Exception $e) {
            abort(10001, $e->getMessage());
        }
    }

    /**
     *  手动设置调用终端
     */
    public function client($type = 'admin')
    {
        $this->type = $type;
        return $this;
    }

    /**
     * 返回实例
     */
    public function new()
    {
        $this->getClient();
        $this->setConfig();
        return $this->api;
    }

    /**
     * 小程序服务
     */
    public function data(array $data = [], bool $is_secret = false)
    {
        $this->data = $data;
        if ($is_secret) {
            $this->data['appid']  = $this->client->appid;
            $this->data['secret'] = $this->client->secret;
        }
        return $this;
    }

    /**
     * POST接口Body快捷入口
     * @param string $uri
     */
    public function postBody(string $uri)
    {
        $this->data = ['body' => $this->data];
        return $this->post($uri);
    }

    /**
     * POST接口Json快捷入口
     * @param string $uri
     */
    public function postJson(string $uri)
    {
        $this->data = ['json' => $this->data];
        return $this->post($uri);
    }

    /**
     * POST接口xml快捷入口
     * @param string $uri
     */
    public function postXml(string $uri)
    {
        $this->data = ['xml' => $this->data];
        return $this->post($uri);
    }

    /**
     * POST接口
     */
    public function post(string $uri)
    {
        try {
            $this->setConfig();
            $response = $this->api->getClient()->post($uri, $this->data);
            if ($response->isFailed()) {
                abort(10001, $response['errmsg']);
            }
            return $response;
        } catch (\Exception $e) {
            exitjson(10002, $e->getMessage());
        }
    }

    /**
     * Get接口
     */
    public function get(string $uri)
    {
        try {
            $this->setConfig();
            $response = $this->api->getClient()->get($uri, ['query' => $this->data]);
            if ($response->isFailed()) {
                abort(10001, $response['errmsg']);
            }
            return $response;
        } catch (\Exception $e) {
            exitjson(10002, $e->getMessage());
        }
    }
}
