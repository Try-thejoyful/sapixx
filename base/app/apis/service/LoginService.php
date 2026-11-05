<?php

/**
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 用户登录
 */
declare(strict_types=1);


namespace base\app\apis\service;

use base\model\SystemUser;
use base\model\SystemUserRelation;
use base\model\SystemUserRuid;
use invite\Invite;

class LoginService
{

    /**
     * 账号密码登录
     */
    public static function loginSuccess($rel)
    {
        $data['uid'] = $rel->id;
        $data['ucode'] = $rel->invite_code;
        $data['token'] = app()->jwt->enJwt($rel->id);
        $data['session_id'] = app()->session->getId();
        return enjson(200, '登录成功', $data);
    }

    /**
     * 账号密码登录
     */
    public static function passwordLogin()
    {
        $phone       = input('phone');
        $password    = input('password');
        $re_password = input('re_password');
        //如果输入了确认密码,则为注册,不输入确认密码则为登录
        $secret = password_hash(md5($phone), PASSWORD_DEFAULT);
        if (empty($re_password) == false) {
            $rel = SystemUser::apps()->where(['phone' => $phone, 'is_delete' => 0])->findOrEmpty();
            if (!$rel->isEmpty()) {
                return enjson(403, '账号已存在');
            }
            $rel = self::createUser(['phone' => $phone, 'login_id' => $phone, 'password' => $password, 'secret' => $secret], input('invite/s'));
        } else {
            $rel = SystemUser::where(['phone' => $phone, 'is_delete' => 0, 'is_lock' => 0])->findOrEmpty();
            if ($rel->isEmpty()) {
                return enjson(403, '账号被禁止登录或不存在');
            }
            if (empty($rel->password)) {
                return enjson(403, '账号未设置密码，请使用其它登录方式');
            }
            if (!password_verify(md5($password), $rel->password)) {
                return enjson(403, '密码错误');
            }
            //更新终端账号最后登录时间
            self::hasUserRuid($rel->id, ['login_id' => $phone, 'secret' => $secret]);
        }
        return self::loginSuccess($rel);
    }

    /**
     * 手机号验证码登录,如果账号不存在则注册
     */
    public static function phoneLogin()
    {
        $phone = input('phone/d');
        if (!app()->sms->isCodeToken($phone, input('sms/d'), input('smskey/s'))) {
            return enjson(403, '验证码错误');
        }
        $login_id = input('openid/s') ?: $phone;
        $rel = SystemUser::apps()->where(['phone' => $phone, 'is_delete' => 0])->findOrEmpty();
        if ($rel->isEmpty()) {
            $rel = self::createUser(['phone' => $phone, 'login_id' => $login_id, 'secret' => password_hash(md5($login_id), PASSWORD_DEFAULT)], input('invite/s'));
        } else {
            if ($rel->is_lock) {
                return enjson(11104, '账号已被锁定');
            }
            $rel->update_time = time();
            $rel->save();
            //创建用户终端子账号,如果存在则更新登录时间
            self::hasUserRuid($rel->id, ['login_id' => $login_id, 'secret' => password_hash(md5($login_id), PASSWORD_DEFAULT)]);
        }
        return self::loginSuccess($rel);
    }

    /**
     * 创建微信用户
     * @param array $data = ['login_id'=>'','unionid'=>'','secret'=>'',];
     */
    public static function wechatLogin($param)
    {
        if (empty($param['login_id'])) {
            return;
        }
        $invite = input('invite/s', ''); //邀请码
        if (empty($param['unionid'])) {
            //微信登录openid登录
            $ruid = SystemUserRuid::apps()->where(['client_id' => request()->client->id, 'login_id' => $param['login_id'], 'is_delete' => 0])->findOrEmpty();
            if ($ruid->isEmpty()) {
                return self::createUser(['login_id' => $param['login_id'], 'secret' => $param['secret']], $invite);
            }
            $user = SystemUser::apps()->findOrEmpty($ruid->uid);
            if ($user->is_lock) {
                return;
            }
            $user->update_time = time();
            $user->save();
            return $user;
        } else {
            //微信unionid登录(一般微信开放平台登录会有unionid)
            $rel = SystemUser::apps()->where(['unionid' => $param['unionid'], 'is_delete' => 0])->findOrEmpty();
            if ($rel->isEmpty() == false) {
                if ($rel->is_lock) {
                    return;
                }
                $rel->update_time = time();
                $rel->save();
                return $rel;
            }
            // 如果通过unionid找不到用户，则通过OPENID关联现有ruid到用户
            $ruid = SystemUserRuid::apps()->where(['client_id' => request()->client->id, 'login_id' => $param['login_id'], 'is_delete' => 0])->findOrEmpty();
            if ($ruid->isEmpty()) {
                return self::createUser(['login_id' => $param['login_id'], 'unionid' => $param['unionid'], 'secret' => $param['secret']], $invite);
            }
            // 如果ruid存在但通过unionid找不到用户，则关联现有ruid到用户
            $user = SystemUser::apps()->findOrEmpty($ruid->uid);
            if ($user->is_lock) {
                return;
            }
            $user->unionid = $param['unionid'];
            $user->update_time = time();
            $user->save();
            return $user;
        }
    }

    /**
     * 创建终端账号或者更新最后登录时间
     * @param array $data = ['login_id' => '','secret' => ''];
     */
    public static function hasUserRuid($uid, $param)
    {
        $ruid = SystemUserRuid::apps()->uid($uid)->where(['client_id' => request()->client->id])->findOrEmpty();
        if ($ruid->isEmpty()) {
            SystemUserRuid::create([
                'uid'       => $uid,
                'login_id'  => $param['login_id'],
                'secret'    => $param['secret'],
                'client_id' => request()->client->id,
                'apps_id'   => request()->apps->id,
                'login_ip'  => request()->ip(),
                'update_time' => time(),
            ]);
        } else {
            $ruid->login_ip    = request()->ip();
            $ruid->login_id    = $param['login_id'];
            $ruid->update_time = time();
            $ruid->save();
        }
    }

    /**
     * 创建用户,并创建账号关系
     * @param array $data = ['login_id' => '','secret' => '','phone' => '','unionid' => '','password' => ''];
     */
    public static function createUser($param, $invite = null)
    {
        if (isset($param['phone'])) {
            $data['phone'] = $param['phone'];
        }
        if (isset($param['unionid'])) {
            $data['unionid'] = $param['unionid'];
        }
        if (isset($param['password'])) {
            $data['password'] = password_hash(md5($param['password']), PASSWORD_DEFAULT);
        }
        $data['apps_id'] = request()->apps->id;
        $data['create_time'] = time();
        $data['update_time'] = time();
        $result = SystemUser::create($data);
        if (empty($result)) {
            return;
        }
        //创建用户终端子账号
        SystemUserRuid::create([
            'uid'         => $result->id,
            'login_id'    => $param['login_id'],
            'secret'      => $param['secret'],
            'client_id'   => request()->client->id,
            'apps_id'     => request()->apps->id,
            'login_ip'    => request()->ip(),
            'update_time' => time(),
        ]);
        //创建用户邀请关系
        if (empty($invite) == false) {
            $invite = self::isInvite($invite);
            if ($invite > 0) {
                SystemUserRelation::addLayer($result->id, $invite);
            }
        }
        return $result;
    }

    /**
     * 查找邀请用户ID
     * @param string $invite  邀请码
     * @return int
     */
    public static function isInvite($invite)
    {
        if (empty($invite)) {
            return 0;
        }
        $uid = Invite::deCode($invite);
        if (empty($uid)) {
            return 0;
        }
        $invite = SystemUser::apps()->field('id')->findOrEmpty($uid);
        return $invite->isEmpty() ? 0 : $invite->id;
    }
}
