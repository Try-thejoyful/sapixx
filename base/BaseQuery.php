<?php

/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 数据库查询
 */

declare(strict_types=1);

namespace base;

use think\db\Query;
use think\Request;

class BaseQuery extends  Query
{

    /**
     * 小程序查询条件
     * @param integer $apps_id
     * @return object
     */
    public function apps(int $apps_id = 0)
    {
        return invoke(fn(Request $request) => $this->where('apps_id', $apps_id ?: ($request->apps->id ?? 0)));
    }

    /**
     * 租户查询条件
     * @param integer $tenant_id
     * @return object
     */
    public function tenant(int $tenant_id = 0)
    {
        return invoke(fn(Request $request) => $this->where('tenant_id', $tenant_id ?: ($request->tenant->id ?? 0)));
    }

    /**
     * 注册用户查询条件(请确保应用表中有UID字段再使用)
     * @param integer $uid
     * @return object
     */
    public function uid(int $uid = 0)
    {
        return invoke(fn(Request $request) => $this->where('uid', $uid ?: ($request->user->id ?? 0)));
    }

    /**
     * 插件查询条件(请确保应用表中有plugin_id字段再使用)
     * @param integer $plugin_id
     * @return object
     */
    public function plugin(int $plugin_id)
    {
        return $this->where('plugin_id', $plugin_id);
    }

    /**
     * 根据经纬度查询一个圆周内的距离
     * 使用本方法表中必须有经longitude,纬latitude两个字段
     * @param float   $lng 经
     * @param float   $lat 纬
     * @param integer $km  范围距离
     * @return object
     */
    public function lbs($lng = 0, $lat = 0, $km = 2)
    {
        return $this->whereRaw('latitude > ' . $lat . '-' . $km . ' and latitude < ' . $lat . '+' . $km . ' and longitude > ' . $lng . '-' . $km . ' and longitude < ' . $lng . '+' . $km)->orderRaw('ACOS(SIN((' . $lat . ' * 3.1415) / 180 ) *SIN((latitude * 3.1415) / 180 ) +COS((' . $lat . ' * 3.1415) / 180 ) * COS((latitude * 3.1415) / 180 ) *COS((' . $lng . '* 3.1415) / 180 - (longitude * 3.1415) / 180 ) ) * 6380 asc');
    }
}
