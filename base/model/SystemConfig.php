<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 系统配置表
 */
declare (strict_types = 1);

namespace base\model;
use base\BaseModel;

class SystemConfig extends BaseModel {

    //模型配置
    protected function getOptions(): array {
        return [
            'autoWriteTimestamp' => true,
        ];
    }

    /**
     * 获取配置参数
     * @param  string $title 配置标题
     * @return array 配置参数
     */
    public static function configs(string $title) {
        $rel = self::where(['title' => $title])->find();
        if (empty($rel)) {
            return false;
        }
        return $rel->config;
    }

    /**
     * 编辑和创建配置参数
     * @param  string $title 配置标题
     * @param  array $config 配置参数
     * @return bool 是否成功
     */
    public static function edit(string $title, array $config) {
        $rel = self::where(['title' => $title])->find();
        if (empty($rel)) {
            return self::create(['config' => $config, 'title' => $title]);
        } else {
            $rel->config = $config;
            return $rel->save();
        }
    }
}
