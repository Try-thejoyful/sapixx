<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 工程师管理
 */
namespace app\workstar\validate;
use think\Validate;

class Engineer extends Validate{

    protected $rule = [
        'id'         => 'require|integer',
        'level'      => 'require|number',
        'uid'        => 'require|number',
        'title'      => 'require',
        'phone'      => 'require|mobile',
        'about'      => 'require',
        'occupation' => 'require',
    ];

    protected $message = [
        'id'         => '工程师未找到',
        'uid'        => '必须选择绑定UID',
        'title'      => '姓名必须填写',
        'phone'      => '请认证填写联系电话',
        'about'      => '特长必须填写',
        'occupation' => '职位必须填写',
        'level'      => '等级必须填写',
    ];

    protected $scene = [
        'edit'  => ['uid','title','phone','occupation','about','level'],
    ];
}