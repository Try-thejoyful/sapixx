<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * Mini Program统一接管
 */
declare(strict_types=1);


namespace base\app\admin\validate;

use think\Validate;

class Apps extends Validate
{
    protected $rule = [
        'id'        => 'require|number',
        'app_id'    => 'require|number',
        'tenant_id' => 'require|number',
        'title'     => 'require',
        'about'     => 'require',
        'end_time'  => 'require|date',
    ];

    protected $message = [
        'id'        => 'Missing ID',
        'app_id'    => 'Bound application must be selected',
        'tenant_id' => 'Bound tenant must be selected',
        'title'     => 'AppName is required',
        'about'     => 'App summary is required',
        'end_time'  => 'Expiration time is required',
    ];

    protected $scene = [
        'add'  => ['app_id','tenant_id','title','about','end_time'],
        'edit' => ['id','title','about','end_time'],
    ];
}
