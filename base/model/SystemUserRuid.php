<?php
/**
 * @copyright 2026 All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @author pillar<ltmn@qq.com>
 * 用户ID
 */
declare (strict_types = 1);

namespace base\model;
use base\BaseModel;

class SystemUserRuid extends BaseModel {
    /**
     * 用户Message
     */
    public function user() {
        return $this->hasOne('SystemUser', 'uid', 'id');
    }

    /**
     * 客户端ID
     */
    public function client() {
        return $this->hasOne('SystemAppsClient', 'id', 'client_id');
    }
}
