<?php

/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 用户表
 */

namespace base\model;

use base\BaseModel;
use invite\Invite;
use think\Request;

class SystemUser extends BaseModel
{
    /**
     * 关联多端帐号
     */
    public function client()
    {
        return $this->hasOne('SystemUserRuid', 'uid');
    }

    /**
     * 新增更新服务ID邀请码
     * @param object $data
     */
    public static function onAfterInsert($data)
    {
        //更新邀请码
        $data->invite_code = Invite::enCode($data->id);
        $data->save();
        //创建后事件
        try {
            invoke(fn(Request $request) => eventer('UserAfter', empty($request->app->appname) ? 'tenant' : $request->app->appname, $data));
        } catch (\Exception $e) {
        }
    }

    /**
     * 搜索
     * @param object $query
     * @param string $value
     */
    public function searchKeywordAttr($query, $value)
    {
        if (!empty($value)) {
            if (validate()->isMobile($value)) {
                $query->where('phone', '=', $value);
            } else {
                $query->where('nickname', 'like', '%' . $value . '%');
            }
        }
    }

    //用户头像
    public function getAsFaceAttr($value, $data)
    {
        return $data['face'] ?: DOMAIN . 'common/img/nickname.png';
    }

    //用户昵称
    public function getAsNicknameAttr($value, $data)
    {
        return $data['nickname'] ?: '匿名';
    }

    //绑定手机号别名
    public function getAsPhoneAttr($value, $data)
    {
        return $data['phone'] ?: '未绑定';
    }

    /**
     * 查找邀请用户
     * @param string  $invite_code  邀请码
     */
    public static function isInvite($invite_code)
    {
        if (empty($invite_code)) {
            return;
        }
        $uid = Invite::deCode($invite_code);
        if (empty($uid)) {
            return;
        }
        $invite = self::apps()->where(['id' => $uid])->field('id')->find();
        return $invite->id ?? false;
    }

    /**
     * 手机号创建账号或登录
     * @param string  $phone 手机号
     * @param string  $invite_code 邀请码
     */
    public static function addPhoneUser($phone, $openid, $invite_code)
    {
        if (empty($openid)) {
            $rel = self::apps()->where(['phone' => $phone, 'is_delete' => 0])->findOrEmpty();
            if ($rel->isEmpty()) {
                $data['phone']  = $phone;
                $data['invite'] = $invite_code ?: '';
                $data['apps_id'] = request()->apps->id;
                $data['create_time'] = time();
                $data['update_time'] = time();
                return self::createUser($data);  //创建用户和关系,并返回用户信息
            } else {
                if ($rel->is_lock) {
                    return;
                }
                $rel->update_time = time();
                $rel->save();
                return $rel;
            }
        } else {
            $rel = self::getCreateUser([
                'client_id' => request()->client->id,
                'phone'     => $phone,
                'openid'    => $openid,
                'invite'    => $invite_code
            ]);
            if (empty($rel)) {
                return enjson(11104, '账号认证失败或已被锁定');
            }
            //获取(注册/登录)数据
            $result = SystemUserRuid::addWechatUserRuid([
                'uid'       => $rel->id,
                'client_id' => request()->client->id,
                'apps_id'   => request()->apps->id,
                'login_id'  => $openid
            ]);
            if (empty($result)) {
                return enjson(403, '账号认证失败');
            }
            return $rel;
        }
    }

    /**
     * 创建微信用户
     * @param string  $invite_code 邀请码
     */
    public static function addWechatUser($data)
    {
        try {
            if (empty($data['unionid'])) {
                return self::getCreateUser($data);
            } else {
                $rel = self::apps()->where(['unionid' => $data['unionid'], 'is_delete' => 0])->find();
                if ($rel) {
                    if ($rel->is_lock) {
                        return;
                    }
                    if (isset($data['nickname']) && isset($data['face'])) {
                        $rel->nickname = $data['nickname'];
                        $rel->face     = $data['face'];
                        $rel->save();
                    }
                    return $rel;
                } else {
                    return self::getCreateUser($data, $data['unionid']);
                }
            }
        } catch (\Exception $e) {
            return;
        }
    }

    /**
     * 获取登录用户并更新
     * @param array $data
     * @param string $unionid
     */
    public static function getCreateUser($data, $unionid = null)
    {
        $data['apps_id']  = request()->apps->id;
        $ruid = SystemUserRuid::apps()->where([
            'client_id' => request()->client->id,
            'login_id' => $data['openid'],
            'is_delete' => 0
        ])->findOrEmpty();
        if ($ruid->isEmpty()) {
            return self::createUser($data);
        }
        $rel = self::find($ruid->uid);
        if ($rel->is_lock) {
            return;
        }
        if ($unionid) {
            $rel->unionid = $unionid;
        }
        if (isset($data['nickname']) && isset($data['face'])) {
            $rel->nickname = $data['nickname'];
            $rel->face     = $data['face'];
        }
        $rel->save();
        return $rel;
    }

    /**
     * 创建用户,并创建账号关系
     */
    public static function createUser($data)
    {
        $result = self::create($data);
        if (empty($result)) {
            return;
        }
        //创建关系
        if (!empty($data['invite'])) {
            $invite = self::isInvite($data['invite']);
            if ($invite) {
                SystemUserRelation::addLayer($result->id, $invite);
            }
        }
        return self::find($result->id);
    }
}
