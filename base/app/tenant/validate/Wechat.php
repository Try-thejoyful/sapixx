<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * Mini Program统一接管
 */
declare(strict_types=1);

namespace base\app\tenant\validate;
use think\Validate;

class Wechat extends Validate{

    protected $rule = [
        'category'         => 'require|integer|in:0,1,2,3,4,5',
        'scene'            => 'require|array',
        'method'           => 'require|array',
        'has_audit_team'   => 'require|integer|in:0,1'
    ];
    
    protected $message = [
        'category'       => 'Mini Program category is required',
        'scene'          => 'UGC scene selection is required',
        'method'         => 'UGC security mechanism is required',
        'has_audit_team' => 'UGC review team is required',  
    ];

    protected $scene = [
        'submitWechat' => ['category','scene','method','has_audit_team']
    ];
}