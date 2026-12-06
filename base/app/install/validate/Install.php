<?php
/**
 * @copyright 2026 All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @author pillar<ltmn@qq.com>
 * 链接验证
 */
declare(strict_types=1);

namespace base\app\install\validate;
use think\Validate;

class Install extends Validate
{

    protected $rule = [
        'DB_HOST' => 'require',
        'DB_PORT' => 'require|integer',
        'DB_NAME' => 'require',
        'DB_USER' => 'require',
        'DB_PWD'  => 'require',
    ];

    protected $message = [
        'DB_HOST' => 'Database host is required',
        'DB_PORT' => 'Database port is required',
        'DB_NAME' => 'Database name is required',
        'DB_USER' => 'Username is required',
        'DB_PWD'  => 'Password is required',
    ];

    protected $scene = [
        'db' => ['DB_HOST','DB_PORT','DB_NAME','DB_USER','DB_PWD'],
    ];
}
