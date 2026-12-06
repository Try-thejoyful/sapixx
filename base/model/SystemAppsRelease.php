<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * Mini Program提交状态
 */
declare (strict_types = 1);

namespace base\model;
use base\BaseModel;

class SystemAppsRelease extends BaseModel {

    /**
     * 获取App状态文本
     * @param int $value 状态值
     * @param array $data 数据数组
     * @return string 状态文本
     */
    public function getStateTextAttr($value, array $data) {
        switch ($data['is_commit']) {
        case 1:
            return 'Pending review submit';
        case 2:
            return $data['state'] ? 'Under review' : 'Pending publish';
        case 3:
            $version = (array) app('configs')->version();
            if (($version['open_wechat_tpl_id'] ?: 0) > $data['tpl_id']) {
                return 'Pending upgrade';
            } else {
                return 'Published';
            }
        default:
            return 'Pending upload';
        }
    }
}
