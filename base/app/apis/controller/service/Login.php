<?php

/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 微信认证服务
 */
declare(strict_types=1);


namespace base\app\apis\controller\service;

use base\ApiController;
use base\app\apis\service\LoginService;

class Login extends ApiController
{
    //请求方式
    protected $method = [
        'weapp' => 'post',
        'smslogin' => 'post',
        'userlogin' => 'post'
    ];

    /**
     * 用账号和密码登录
     */
    public function password()
    {
        if (!$this->request->client) {
            return enjson(11005);
        }
        $this->validate($this->param, 'Login.password');
        return LoginService::passwordLogin();
    }

    /**
     * 短信验证码登录
     */
    public function phone()
    {
        if (!$this->request->client) {
            return enjson(11005);
        }
        $this->validate($this->param, 'Login.phone');
        return LoginService::phoneLogin();
    }

    /**
     * 小程序登录接口
     * @return \think\response\Json
     */
    public function weapp()
    {
        if (!$this->request->client) {
            return enjson(11005);
        }
        $this->validate($this->param, 'Login.weapp');
        $data = [];
        $data['appid'] = $this->request->client->appid;
        $data['js_code'] = $this->param['code'];
        $data['grant_type'] = 'authorization_code';
        $is_open_wechat = $this->request->app->config['is_open_wechat'] ?? false;
        if ($is_open_wechat) {
            $app = app()->wechat->openPlatform();
            $data['component_appid'] = $app->getAccount()->getAppId();
            $data['component_access_token'] = $app->getComponentAccessToken()->getToken();
            $response = $app->getClient()->get('sns/component/jscode2session', $data);
            if ($response->isFailed()) {
                return enjson(10001, $response['errmsg']);
            }
        } else {
            $data['secret'] = $this->request->client->secret;
            $response = app()->wechat->data($data)->get('sns/jscode2session');
        }
        $rel = LoginService::wechatLogin(['unionid' => $response['unionid'] ?? '', 'login_id' => $response['openid'], 'secret' => $response['session_key']]);
        if (empty($rel)) {
            return enjson(10001, '账号认证失败');
        }
        return LoginService::loginSuccess($rel);
    }

    /**
     * 公众号接口
     */
    public function official()
    {
        //开始获取登录信息
        if (!$this->request->client) {
            $this->error('应用未找到或禁用');
        }
        $this->validate($this->param, 'Login.wemp');
        try {
            $response = app()->wechat->new()->getOauth()->scopes(['snsapi_userinfo'])->userFromCode(input('code/s'));
            $data = $response->getRaw();
            if (isset($data['errcode'])) {
                abort(403, $data['errmsg']);
            }
            $openid = $response->getId();
            if (empty($openid)) {
                abort(403, '微信账号授权失败');
            }
            //获取unionid
            if (empty($data['unionid'])) {
                $union = app()->wechat->client('wechatmp')->data(['openid' => $openid])->get('cgi-bin/user/info');
                $unionid = $union['unionid'] ?? '';
            } else {
                $unionid = $data['unionid'];
            }
        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }
        $rel = LoginService::wechatLogin(['unionid' => $unionid, 'login_id' => $openid, 'secret' => input('state/s')]);
        if (empty($rel)) {
            $this->error('账号认证失败或已被锁定');
        }
        $this->app->user->setLogin($rel->id);
        $callback = input('callback/s');
        if (!empty($callback)) {
            return redirect(urldecode($callback));
        }
        $get = input('get/s');
        return redirect((string) url('web/' . $get . '/index', ['token' => app()->jwt->enJwt($rel->id)]));
    }
}
