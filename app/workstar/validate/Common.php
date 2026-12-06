<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 商品分类
 */
namespace app\workstar\validate;
use think\Validate;

class Common extends Validate{

    protected $rule = [
        'id'    => 'require|integer',
        'sort'  => 'require|integer',
        'title' => 'require',
    ];

    protected $message = [
        'id'    => 'ID丢失',
        'sort'  => 'Sort order is required',
        'title' => '标题必须填写',
    ];

    protected $scene = [
        'sort' => ['id','sort'],
        'cate' => ['id','title']
    ];
}