<?php

/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 基础模型
 */

declare(strict_types=1);

namespace base;

class BaseModel extends \think\Model
{
    /**
     * 自定义排序公共字段,默认排序字段sort
     * @param  integer $id  条件ID
     * @param  integer $sort  排序字段
     * @param  string  $field
     */
    public function sort(int $id, int $sort = 0, $field = 'sort')
    {
        try {
            $result = $this->apps()->findOrEmpty($id);
            if ($result->isEmpty()) {
                return enjson(10005);
            }
            $result->$field = $sort;
            $result->save();
            return enjson();
        } catch (\Exception $e) {
            return enjson(0, $e->getMessage());
        }
    }

    /**
     * 字段状态修改器
     * @param  integer $id    条件ID
     * @param  string  $field 状态字段名
     */
    public function state(int $id, string $field = 'state')
    {
        try {
            $result = $this->apps()->findOrEmpty($id);
            if ($result->isEmpty()) {
                return enjson(10005);
            }
            $result->$field = $result->$field ? 0 : 1;
            $result->save();
            return enjson();
        } catch (\Exception $e) {
            return enjson(0, $e->getMessage());
        }
    }

    /**
     * 一对一关联
     * 管理查询前台登录用户信息(请确保应用表中有UID字段再使用)
     * @return object
     */
    public function user()
    {
        return $this->hasOne('base\model\SystemUser', 'id', 'uid')->field(['id', 'apps_id', 'invite_code', 'phone', 'nickname', 'face'])->append(['as_face', 'as_nickname', 'as_phone']);
    }
}
