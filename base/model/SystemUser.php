<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 用户表
 */
declare (strict_types = 1);

namespace base\model;
use base\BaseModel;
use invite\Invite;
use think\Request;

class SystemUser extends BaseModel {
    /**
     * 关联多端帐号
     */
    public function client() {
        return $this->hasOne('SystemUserRuid', 'uid');
    }

    /**
     * 更新服务ID邀请码
     * @param object $data
     */
    public static function onAfterInsert($data) {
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
    public function searchKeywordAttr($query, $value) {
        if (! empty($value)) {
            if (validate()->isMobile($value)) {
                $query->where('phone', '=', $value);
            } else {
                $query->where('nickname', 'like', '%' . $value . '%');
            }
        }
    }

    /**
     * 获取后转换用户头像
     * @param string $value 头像
     * @param array $data 数据
     * @return string 头像
     */
    public function getAsFaceAttr($value, $data) {
        return $data['face'] ?: DOMAIN . 'common/img/nickname.png';
    }

    /**
     * 获取后转换用户昵称
     * @param string $value 昵称
     * @param array $data 数据  
     * @return string 昵称
     */
    public function getAsNicknameAttr($value, $data) {
        return $data['nickname'] ?: '匿名';
    }

    /**
     * 获取后转换用户绑定手机号别名
     * @param string $value 手机号
     * @param array $data 数据  
     * @return string 手机号
     */
    public function getAsPhoneAttr($value, $data) {
        return $data['phone'] ?: '未绑定';
    }
}
