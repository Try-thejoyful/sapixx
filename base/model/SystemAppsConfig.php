<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 租户配置表
 */
declare (strict_types = 1);

namespace base\model;
use base\BaseModel;

class SystemAppsConfig extends BaseModel {

    //模型配置
    protected function getOptions(): array {
        return [
            'autoWriteTimestamp' => true,
        ];
    }

    /**
     * 发布状态
     */
    public function send() {
        return $this->hasOne('SystemAppsRelease', 'client_id');
    }

    /**
     * 获取配置参数
     * @param  string $title 应用类型
     * @param  boolean $is_config 是否返回配置参数
     * @return object 应用配置参数
     */
    public static function configs(string $title, $is_config = false) {
        $rel = self::apps()->where(['title' => $title])->find();
        if (empty($rel)) {
            return false;
        }
        return $is_config ? $rel->config : $rel;
    }
}
