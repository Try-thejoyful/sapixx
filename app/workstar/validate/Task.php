<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 工单
 */
namespace app\workstar\validate;
use think\Validate;

class Task extends Validate{

    protected $rule = [
        'id'            => 'integer',
        'ids'           => 'integer|>:0',
        'guest_id'      => 'integer|>:0',
        'engineer_id'   => 'integer|>:0',
        'pay_type'      => 'integer|in:2,3,4',
        'report_type'   => 'integer|in:0,1,2,3',
        'keep'          => 'integer|in:0,1,2,3',
        'rate'          => 'integer|in:1,2,3,4,5',
        'product_id'    => 'integer',
        'sale_id'       => 'integer',
        'name'          => 'require',
        'address'       => 'require',
        'phone'         => 'require|mobile',
        'product_name'  => 'require',
        'product_model' => 'require',
        'items_ids'     => 'require',
        'method_id'     => 'require|>:0',
        'real_question' => 'require',
        'solution'      => 'require',
        'question'      => 'require',
        'longitude'     => 'require',
        'latitude'      => 'require',
        'service_time'  => 'require',
        'level'         => 'require',
        'reason'        => 'require',
        'images'        => 'require',
        'date'          => 'require|dateFormat:Y-m'
    ];

    protected $message = [
        'id'            => '工单未找到',
        'ids'           => '没有信息',
        'guest_id'      => '必须选择客户',
        'engineer_id'   => '必须指定工程师',
        'product_id'    => '提交服务的产品必须选择',
        'sale_id'       => '客户产品未选择',
        'name'          => '联系人必须填写',
        'address'       => '联系地址必须填写',
        'phone.require' => '联系电话必须填写',
        'phone.mobile'  => '联系电话输入错误',
        'product_name'  => '产品名称必须填写',
        'product_model' => '产品类型必须填写',
        'question'      => '故障标示必须填写',
        'items_ids'     => '服务项目必须填写',
        'method_id'     => '服务方式必须填写',
        'real_question' => '真实问题须填写',
        'solution'      => '解决方案必须填写',
        'longitude'     => '未找到位置信息',
        'latitude'      => '未找到位置信息',
        'service_time'  => '预计服务时间必须输入',
        'level'         => '紧急程度必须选择',
        'reason'        => '原因必须输入',
        'images'        => '故障图片或小视频必须上传',
        'pay_type'      => '付款方式不正确',
        'keep'          => '免单等操作不正确',
        'rate'          => '评价值不正确',
        'date'          => '日期格式不正确'
    ];

    protected $scene = [
        'userCreate'     => ['report_type','product_id','sale_id','name','address','phone','product_name','product_model','question','longitude','latitude'],
        'engineerCreate' => ['report_type','guest_id','sale_id','name','address','phone','product_name','product_model','question','longitude','latitude'],
        'getTask'        => ['id','method_id','service_time'],
        'transferTask'   => ['id','engineer_id','level','method_id','service_time'],
        'cancelTask'     => ['id','reason'],
        'clickSign'      => ['id','longitude','latitude'],
        'finishTask'     => ['id','real_question','solution','method_id','items_ids'],
        'solveTask'      => ['id','real_question','solution'],
        'clickDoPay'     => ['id','pay_type','keep'],
        'setRate'        => ['id','rate'],
        'date'           => ['date'],
        'idDate'         => ['ids','date'],
        'ids'            => ['ids']
    ];
}