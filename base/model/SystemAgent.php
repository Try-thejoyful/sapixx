<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 代理管理
 */
declare(strict_types=1);

namespace base\model;

use base\BaseModel;
use base\model\SystemTenant;

class SystemAgent extends BaseModel
{
    /**
     * 一对多关联
     */
    public function tenant()
    {
        return $this->hasMany(SystemTenant::class, 'agent_id');
    }
}
