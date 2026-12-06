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

class App extends Validate
{
    protected $rule = [
        'id'         => 'require|number',
        'sort'       => 'require|number',
        'is_cloud'   => 'require|integer|in:0,1',
        'cloud_url'  => 'url',
        'appname'    => 'require|alphaNum',
        'title'      => 'require',
        'logo'       => 'require',
        'about'      => 'require',
        'expire_day' => 'require|number',
        'price'      => 'require|float',
    ];
    protected $message = [
        'id'         => 'Missing ID',
        'sort'       => 'Sort order is required',
        'is_cloud'   => 'Invalid application type',
        'cloud_url'  => 'Invalid callback URL',
        'appname'    => 'Directory name may only contain letters',
        'title'      => 'Name is required',
        'logo'       => 'Logo is required',
        'about'      => 'Summary is required',
        'expire_day' => 'Trial days are required and must be an integer',
        'price'      => 'Purchase price is required'
    ];

    protected $scene = [
        'sort'    => ['id','sort'],
        'edit'    => ['id','is_cloud','cloud_url','title','about','expire_day','price'],
        'install' => ['logo','appname','title','about','expire_day','price'],
        'plugin'  => ['logo','appname','title','logo','about','price'],
    ];
}
