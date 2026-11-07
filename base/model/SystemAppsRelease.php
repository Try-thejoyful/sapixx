<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 小程序提交状态
 */
declare (strict_types = 1);

namespace base\model;
use base\BaseModel;

class SystemAppsRelease extends BaseModel {

    /**
     * 获取应用状态文本
     * @param int $value 状态值
     * @param array $data 数据数组
     * @return string 状态文本
     */
    public function getStateTextAttr($value, array $data) {
        switch ($data['is_commit']) {
        case 1:
            return '待提审';
        case 2:
            return $data['state'] ? '审核中' : '待发布';
        case 3:
            $version = (array) app('configs')->version();
            if (($version['open_wechat_tpl_id'] ?: 0) > $data['tpl_id']) {
                return '待升级';
            } else {
                return '已发布';
            }
        default:
            return '待上传';
        }
    }
}
