<?php

/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 小程序公共接口
 */

namespace app\common\api\v1;

use base\Api;
use base\model\SystemUser;
use base\model\SystemApps;
use base\model\SystemUserRelation;
use think\Request;

class User extends Api
{

    //登录的用户才允许访问
    //  protected $middleware = ['apiAuth'];

    /*
    * 判断是否应用创始人
    * @return void
    */
    public function isFounder()
    {
        app('api')->apiSign();
        app('api')->checkLogin();
        $result = SystemApps::field('uid')->where(['id' => $this->request->apps->id])->find();
        if ($result->uid == $this->request->user->id) {
            return enjson(200, ['status' => 1]);
        }
        return enjson(200, ['status' => 0]);
    }

    /**
     * 读取登录用户信息
     * @return void
     */
    public function getUserInfo()
    {
        app('api')->apiSign();
        app('api')->checkLogin();
        $result = $this->request->user;
        $result->visible(['invite_code', 'face', 'nickname', 'phone_uid', 'sex', 'login_time', 'create_time']);
        $data = $result->toArray();
        $data['phone'] = en_phone($result->phone_uid);
        return enjson(200, $data);
    }

    /**
     * 通过邀请码,读取用户信息
     * @return void
     */
    public function getCodeUser()
    {
        $ucode = de_code(strtoupper($this->request->param('ucode/s')));
        if (empty($ucode)) {
            return enjson(204);
        }
        app('api')->apiSign(['ucode' => $ucode]);
        $result = SystemUser::app()->where(['id' => $ucode])->field('nickname,invite_code,face')->find();
        if (empty($result)) {
            return enjson(204);
        }
        return enjson(200, $result);
    }

    /**
     * 通过手机号
     * @return void
     */
    public function getPhoneUser()
    {
        $param['phone'] = $this->request->param('phone/d');
        $this->validate($param, 'User.getphone');
        app('api')->apiSign($param);
        $result = SystemUser::app()->where(['phone_uid' => $param['phone']])->field('nickname,invite_code,face')->find();
        if (empty($result)) {
            return enjson(204);
        }
        return enjson(200, $result);
    }

    /**
     * 验证是否设置安全密码
     * @param  int $uid 用户ID
     * @param  string $safepassword 验证的安全密码
     */
    public function isSafePassword()
    {
        app('api')->apiSign();
        $result = SystemUser::where(['id' => $this->request->user->id])->field('safe_password')->find();
        return enjson($result->safe_password ? 200 : 204);
    }

    /**
     * 检查旧的安全密码
     */
    public function checkSafePassword()
    {
        if (IS_POST) {
            $param['safepassword'] = $this->request->param('safepassword/s');
            $this->validate($param, 'User.safePassword');
            app('api')->apiSign($param);
            $result = SystemUser::where(['id' => $this->request->user->id])->field('safe_password')->find();
            if (password_verify(md5($param['safepassword']), $result->safe_password)) {
                return enjson(200);
            } else {
                return enjson(403, '安全密码不正确');
            }
        }
    }

    /**
     * 设置安全密码
     * @return void
     */
    public function setSafePassword()
    {
        if (IS_POST) {
            $param = [
                'safepassword'    => $this->request->param('safepassword/s'),
                'resafepassword'  => $this->request->param('resafepassword/s'),
                'code'            => $this->request->param('code/s')
            ];
            app('api')->apiSign($param);
            $param = [
                'safepassword'      => $param['safepassword'],
                'password_confirm'  => $param['resafepassword'],
                'code'              => $param['code']
            ];
            $this->validate($param, 'User.setSafePassword');
            $result = SystemUser::where(['id' => $this->request->user->id])->field('phone_uid')->find();
            if (!app('sms')->isCode($result->phone_uid, $param['code'])) {
                return enjson(403, '验证码错误');
            }
            $result =  SystemUser::updateSafePasspord($this->request->user->id, $param['safepassword']);
            return enjson($result ? 200 : 403);
        }
    }

    /**
     * 读取我的推荐用户(只显示两层关系)
     * @return void
     */
    public function levelUser()
    {
        app('api')->apiSign(['page' => $this->request->param('page/d', 1)]);
        $info = SystemUserRelation::levelUser($this->request->user->id, 1);
        return enjson($info ? 200 : 204, $info);
    }
}
