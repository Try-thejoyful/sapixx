<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo  产品管理
 */
namespace app\workstar\validate;
use think\Validate;

class Product extends Validate{

    protected $rule = [
        'id'          => 'require|integer',
        'guest_id'    => 'require|integer|>:0',
        'product_id'  => 'require|integer|>:0',
        'sale_date'   => 'require|date',
        'exp_date'    => 'require|date',
        'brand_id'    => 'require|integer|>:0',
        'category_id' => 'require|integer|>:0',
        'number'      => 'require',
        'title'       => 'require',
        'model'       => 'require',
    ];

    protected $message = [
        'id'          => '产品未找到',
        'guest_id'    => '客户必须选择',
        'product_id'  => '产品必须选择',
        'sale_date'   => '销售日期必须输入',
        'exp_date'    => '过保日期必须输入',
        'brand_id'    => '品牌必须选择',
        'category_id' => '类型必须填写',
        'number'      => '产品编号必须填写',
        'title'       => '名称必须填写',
        'model'       => '型号必须填写',
    ];

    protected $scene = [
        'edit' => ['brand_id','category_id','title','model'],
        'sale' => ['guest_id','product_id','sale_date','exp_date','title','model'],
        'create' => ['guest_id','product_id','sale_date','exp_date','title','model'],
        'update' => ['id','sale_date','exp_date']
    ];
}