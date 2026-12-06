<?php

/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * Mini Program公共接口
 */
declare(strict_types=1);


namespace base\app\apis\controller\common;

use base\ApiController;
use base\model\SystemUser;
use apixx\filesystem\facade\Filesystem;
use util\Dir;

class Weapp extends ApiController
{
    //需要登录验证
    protected $acl = ['setUserProfile', 'bindPhone', 'getPhoneSms'];

    //请求方式
    protected $method = [
        'getOpenid' => 'post',
        'getPhone' => 'post',
        'setUserProfile' => 'post',
        'bindPhone' => 'post',
        'getPhoneSms' => 'post',
        'getCode' => 'post',
        'getCodes' => 'post',
        'getQrcode' => 'post'
    ];

    /**
     * 获取微信用户OPENID
     */
    public function getOpenid()
    {
        if (!$this->request->client) {
            return enjson(11005);
        }
        $param['code'] = $this->request->param('code/s');
        $this->validate($param, 'Login.weapp');
        $data = [
            'appid' => $this->request->client->appid,
            'js_code' => $param['code'],
            'grant_type' => 'authorization_code',
        ];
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
        if (empty($response['openid'])) {
            return enjson(10001, 'Failed to get OPENID');
        }
        return enjson(200, ['openid' => $response['openid']]);
    }

    /**
     * 获取微信手机号(并增加验证码签证)
     */
    public function getPhone()
    {
        $code = $this->request->param('code');
        $response = app()->wechat->data(['code' => $code])->postJson('wxa/business/getuserphonenumber');
        $data['phone'] = $response['phone_info']['phoneNumber'];;
        $data['code']  = getcode(4);
        $data['smskey'] = app()->sms->setCode($data);
        return enjson(200, $data);
    }

    /**
     * 设置头像和昵称
     */
    public function setUserProfile()
    {
        $face = $this->request->param('face/s');
        $nickname = $this->request->param('nickname/s');
        if (empty($face) && empty($nickname)) {
            return enjson(10002, 'Avatar or nickname was not updated');
        }
        if (!empty($face)) {
            $data['face'] = $face;
        }
        if (!empty($nickname)) {
            $data['nickname'] = $nickname;
        }
        SystemUser::apps()->cache(true)->where(['id' => $this->request->user->id])->update($data);
        return enjson(200);
    }

    /**
     * Bind WeChat手机号
     */
    public function bindPhone()
    {
        $code = $this->request->param('code');
        $response = app()->wechat->data(['code' => $code])->postJson('wxa/business/getuserphonenumber');
        $phone = $response['phone_info']['phoneNumber'];
        if ($this->request->user->phone == $phone) {
            return enjson(403, 'Phone number is unchanged');
        }
        $condition['phone'] = $phone;
        $rel = SystemUser::apps()->where($condition)->field('id')->find();
        if ($rel) {
            return enjson(403, 'Phone number already in use');
        }
        $result = SystemUser::where(['id' => $this->request->user->id])->update(['phone' => $phone]);
        if ($result) {
            return enjson(200, 'Phone bound successfully', ['phone' => $phone]);
        }
        return enjson(403, 'Phone binding failed');
    }

    /**
     * 获取已Bind phone验证码
     */
    public function getPhoneSms()
    {
        if (empty($this->request->user->phone)) {
            return enjson(302, 'Please bind a phone number first');
        }
        $code = $this->request->param('code');
        $response = app()->wechat->data(['code' => $code])->postJson('wxa/business/getuserphonenumber');
        $phone = $response['phone_info']['phoneNumber'];
        if ($this->request->user->phone != $phone) {
            return enjson(403, 'Phone verification failed');
        }
        $sms = app()->sms->getCode($this->request->user->phone);
        return enjson(200, $sms);
    }

    /**
     * 获取二维码地址
     * @return string
     */
    protected function getQrcodePath()
    {
        $appname = $this->request->app ? $this->request->app->appname : 'storage';
        $apps_id = $this->request->apps ? DS . idcode($this->request->apps->id, false) : '';
        return PATH_RES . $appname . $apps_id . DS . 'qrcode';
    }

    /**
     * 获取Mini Program码
     * 适用于需要的码数量较少的业务场景。通过该接口生成的Mini Program码，永久有效，有数量限制
     * https://developers.weixin.qq.com/miniprogram/dev/OpenApiDoc/qrcode-link/qr-code/getQRCode.html
     */
    public function getCode()
    {
        $scene = $this->request->param('scene/a');
        $page = $this->request->param('page/s', 'pages/index');
        $param = $page . '?' . http_build_query($scene);
        //二维码路径与name
        $rootpath = $this->getQrcodePath();
        $filename = md5($param) . '.jpg';
        //判断路径是否存在,不存在创建路径
        if (Dir::mkDirs($rootpath)) {
            $filepath = $rootpath . DS . $filename;
            $configs = Filesystem::getConfig();
            $savepath = str_replace('\\', '/', substr($filepath, strlen($configs['disks']['public']['root'])));
            $url = $configs['disks']['public']['url'] ?? $this->request->root(true) . '/res';
            //请求微信
            $response = app()->wechat->data(['path' => $param])->postJson('wxa/getwxacode');
            $response->saveAs($filepath);
            return enjson(200, ['url' => $url . $savepath]);
        } else {
            return enjson(403, 'Directory permission denied');
        }
    }

    /**
     * 获取不限制的Mini Program码
     * 适用于需要的码数量极多的业务场景。通过该接口生成的Mini Program码，永久有效，数量暂无限制
     * https://developers.weixin.qq.com/miniprogram/dev/OpenApiDoc/qrcode-link/qr-code/getUnlimitedQRCode.html
     */
    public function getCodes()
    {
        $scene = $this->request->param('scene/a');
        $page = $this->request->param('page/s', 'pages/index');
        $param = $page . '?' . http_build_query($scene);
        //二维码路径与name
        $rootpath = $this->getQrcodePath();
        $filename = md5($param) . '.jpg';
        //判断路径是否存在,不存在创建路径
        if (Dir::mkDirs($rootpath)) {
            $filepath = $rootpath . DS . $filename;
            $configs = Filesystem::getConfig();
            $savepath = str_replace('\\', '/', substr($filepath, strlen($configs['disks']['public']['root'])));
            $url = $configs['disks']['public']['url'] ?? $this->request->root(true) . '/res';
            //请求微信
            $response = app()->wechat->data(['page' => $page, 'scene' => http_build_query($scene)])->postJson('wxa/getwxacodeunlimit');
            $response->saveAs($filepath);
            return enjson(200, ['url' => $url . $savepath]);
        } else {
            return enjson(403, 'Directory permission denied');
        }
    }

    /**
     * 获取Mini Program二维码
     * 适用于需要的码数量较少的业务场景。通过该接口生成的Mini Program码，永久有效，有数量限制
     * https://developers.weixin.qq.com/miniprogram/dev/OpenApiDoc/qrcode-link/qr-code/createQRCode.html
     */
    public function getQrcode()
    {
        $scene = $this->request->param('scene/a');
        $page = $this->request->param('page/s', 'pages/index');
        $param = $page . '?' . http_build_query($scene);
        //二维码路径与name
        $rootpath = $this->getQrcodePath();
        $filename = md5($param) . '.jpg';
        //判断路径是否存在,不存在创建路径
        if (Dir::mkDirs($rootpath)) {
            $filepath = $rootpath . DS . $filename;
            $configs = Filesystem::getConfig();
            $savepath = str_replace('\\', '/', substr($filepath, strlen($configs['disks']['public']['root'])));
            $url = $configs['disks']['public']['url'] ?? $this->request->root(true) . '/res';
            //请求微信
            $response = app()->wechat->data(['path' => $param])->postJson('cgi-bin/wxaapp/createwxaqrcode');
            $response->saveAs($filepath);
            return enjson(200, ['url' => $url . $savepath]);
        } else {
            return enjson(403, 'Directory permission denied');
        }
    }
}
