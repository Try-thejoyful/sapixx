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
     * 更新服务ID邀请码
     * @param object $data
     */
    public static function onAfterInsert($data)
    {
        $data->invite_code = Invite::enCode($data->id);
        $data->save();
        try {
            invoke(fn(Request $request) => eventer('UserAfter', empty($request->app->appname) ? 'tenant' : $request->app->appname, $data));
        } catch (\Exception $e) {
            // 仅记录错误,不影响用户创建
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
}
