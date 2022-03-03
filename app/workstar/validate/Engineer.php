<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 商品分类
 */
namespace app\workstar\validate;
use think\Validate;

class Engineer extends Validate{

    protected $rule = [
        'id'         => 'require|number',
        'level'      => 'require|number',
        'uid'        => 'require|number',
        'title'      => 'require',
        'about'      => 'require',
        'occupation' => 'require',
    ];

    protected $message = [
        'id'         => 'ID丢失',
        'uid'        => '必须选择绑定UID',
        'title'      => '姓名必须填写',
        'about'      => '特长必须填写',
        'occupation' => '职位必须填写',
        'level'      => '等级必须填写',
    ];

    protected $scene = [
        'edit'  => ['uid','title','occupation','about','level'],
    ];
}