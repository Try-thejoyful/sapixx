<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 商品分类
 */
namespace app\allwin\validate;
use think\Validate;

class Category extends Validate{

    protected $rule = [
        'token'   => 'require|max:25|token',
        'id'      => 'require|number',
        'sort'    => 'require|number',
        'title'   => 'require',
        'content' => 'require',
    ];

    protected $message = [
        'id'      => 'ID丢失',
        'sort'    => '排序序号必须填写',
        'title'   => '分类名称必须填写',
        'content' => '分类别名必须填写',
    ];

    protected $scene = [
        'sort' => ['id', 'sort'],
        'add'  => ['title', 'content'],
        'edit' => ['id', 'title', 'content'],
        'save' => ['title','content'],
    ];
}