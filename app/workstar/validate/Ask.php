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

class Ask extends Validate{

    protected $rule = [
        'id'          => 'require|integer',
        'category_id' => 'require|integer',
        'title'       => 'require',
        'content'     => 'require',
        'img'         => 'require',
        'imgs'        => 'require',
        'answer'      => 'require',
        'sort'        => 'require'
    ];

    protected $message = [
        'id'          => 'ID丢失',
        'title'       => '标题必须填写',
        'category_id' => '知识库分类必须填写',
        'note'        => '知识库简述必须填写',
        'content'     => '内容必须填写',
        'answer'      => '回答内容必须填写',
        'img'         => '默认图片必须选择',
        'sort'        => '排序必须填写',
    ];

    protected $scene = [
        'sort' => ['id','sort'],
        'cate' => ['id','title'],
        'edit' => ['id','title','category_id','note','answer','content'],
    ];
}