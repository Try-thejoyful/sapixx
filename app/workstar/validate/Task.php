<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 工单
 */
namespace app\workstar\validate;
use think\Validate;

class Task extends Validate{

    protected $rule = [
        'id'            => 'integer',
        'product_id'    => 'integer',
        'sale_id'       => 'integer',
        'name'          => 'require',
        'address'       => 'require',
        'phone'         => 'require|mobile',
        'product_name'  => 'require',
        'product_model' => 'require',
        'service_id'    => 'require',
        'method_id'     => 'require',
        'real_question' => 'require',
        'programme'     => 'require',
        'question'      => 'require',
    ];

    protected $message = [
        'id'            => '工单出错',
        'product_id'    => '产品必须选择',
        'sale_id'       => '产品必须选择',
        'name'          => '联系人必须填写',
        'address'       => '联系地址必须填写',
        'phone'         => '联系电话必须填写',
        'product_name'  => '产品名称必须填写',
        'product_model' => '产品类型必须填写',
        'question'      => '故障标示必须填写',
        'service_id'    => '服务项目必须填写',
        'method_id'     => '服务方式必须填写',
        'real_question' => '真实问题须填写',
        'programme'     => '解决方案必须填写',
    ];

    protected $scene = [
        'edit' => ['product_id','sale_id','name','address','phone','product_name','product_model'],
        'sceneEdit' => ['uid','product_id','sale_id','name','address','phone','product_name','product_model','service_id','method_id','real_question','programme'],
        'storeEdit' => ['uid','product_id','sale_id','name','address','phone','product_name','product_model'],
    ];
}