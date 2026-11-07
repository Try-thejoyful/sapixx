<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 扩展管理
 */
declare (strict_types = 1);

namespace base\model;
use base\BaseModel;
use util\Ary;
use util\Dir;

class SystemPlugin extends BaseModel {
    /**
     * 开通的扩展
     */
    public function plugins() {
        return $this->hasMany(SystemPlugins::class, 'plugin_id');
    }

    /**
     * 获取扩展配置参数
     * @param  string $value 配置参数
     * @param  array $data 数据数组
     * @return string 配置参数
     */
    public function getConfigAttr($value, array $data) {
        return app('configs')->plugin($data['appname']);
    }

    /**
     * 获取扩展状态文本
     * @param int $value 状态值
     * @param array $data 数据数组
     * @return string 状态文本
     */
    public function getLockTextAttr($value, array $data) {
        $status = [0 => '上架', 1 => '下架'];
        return $status[$data['is_lock']] ?? '未知';
    }

    /**
     * 获取扩展Logo路径
     * @param  string $value Logo路径
     * @param  array $data 数据数组
     * @return string Logo路径
     */
    public function getLogoAttr($value, array $data) {
        if (empty($value)) {
            if (file_exists(PATH_STATIC . 'plugin' . DS . $data['appname'] . DS . 'logo.png')) {
                return DOMAIN . 'static/plugin/' . $data['appname'] . '/logo.png';
            } else {
                return DOMAIN . 'common/img/error.png';
            }
        } else {
            return $value;
        }
    }

    /**
     * 获取扩展绑定小程序数量
     * @param int $value 绑定数量
     * @param array $data 数据数组
     * @return int 绑定数量
     */
    public function getBindCountAttr($value, array $data) {
        return count(explode(',', $data['app_ids'] ?? ''));
    }

    /**
     * 待安装APP列表
     * @return array 待安装APP列表
     */
    public static function offPlugin() {
        $install_app = self::column('appname');
        $install     = array_values(Ary::array_remove_empty(array_diff(Dir::getDir(PATH_PLUGIN, FORBIDEN), $install_app)));
        $app         = [];
        foreach ($install as $key => $value) {
            $config = app('configs')->plugin($value);
            if (! empty($config)) {
                $app[$key]            = $config;
                $app[$key]['appname'] = $value;
                $app[$key]['logo']    = DOMAIN . 'common/img/offline.png';
            }
        }
        return $app;
    }

    /**
     * 管理小程序
     * @param  array $param
     */
    public static function edit(array $param) {
        $data['title']       = $param['title'];
        $data['logo']        = $param['logo'] ?? '';
        $data['about']       = $param['about'] ?? '';
        $data['price']       = $param['price'] ?? 0;
        $data['update_time'] = time();
        if (isset($param['id']) && $param['id'] > 0) {
            $data['id'] = $param['id'];
            return self::update($data);
        } else {
            $data['appname']     = strtolower($param['appname']);
            $data['create_time'] = time();
            return self::create($data);
        }
    }
}
