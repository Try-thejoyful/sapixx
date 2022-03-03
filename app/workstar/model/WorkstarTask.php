<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 工单
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarTask extends BaseModel
{
     /**
     * 售后宝用户
     * @return void
     */
    public function guest(){
        return $this->hasOne('WorkstarGuest','id','guest_id');
    }

    /**
     * 通过工程师的ID和工程师中的UID来绑定关系
     * @return void
     */
    public function engineer(){
        return $this->hasOne('WorkstarEngineer','uid','engineer_id');
    }

    /**
     * 微信用户(在工单中工程师ID和是用户的UID)
     * @return void
     */
    public function engineerUser(){
        return $this->hasOne('app\common\model\SystemUser','id','engineer_id');
    }

    /**
     * 协同人
     * @return void
     */
    public function coordination(){
        return $this->hasOne('WorkstarEngineer','uid','coordination');
    }

    /**
     * 微信用户
     * @return void
     */
    public function user(){
        return $this->hasOne('app\common\model\SystemUser','id','uid');
    }



    /**
     * 服务方式
     *
     * @return void
     */
    public function method(){
        return $this->hasOne('WorkstarMethod','id','method_id');
    }


    /**
     * 服务方式
     *
     * @return void
     */
    public function item(){
        return $this->hasOne('WorkstarItems','id','service_id');
    }

    /**
     * 工单流转
     *
     * @return void
     */
    public function process(){
        return $this->hasMany('WorkstarProcess','order_id','id')->order('create_time');
    }

    /**
     * 微信用户
     * @return void
     */
    public function sale(){
        return $this->hasOne('WorkstarSale','id','sale_id');
    }

    /**
     * 工单状态
     * @param int $value
     * @param array $data
     * @return string
     */
    public function getTypeTextAttr($value,$data):string
    {
        if($data['is_lock'] > 0){
            return '已锁定';
        }
        if($data['type'] == -1){
            return '已分配';
        }
        $status = ['待分配','已接单','进行中','待结算','待评价','已完成'];
        return $status[$data['type']];
    }

    /**
     * 报修方式
     * @param int|string $value
     * @param array $data
     * @return string
     */
    public function getReportTextAttr($value,$data):string
    {
        $status = ['快速报修','快速报修','现砀工单','到店工单'];
        return $status[$data['report_type']];
    }

    /**
     * 紧急程度
     * @param int|string $value
     * @param array $data
     * @return string
     */
    public function getLevelTextAttr($value,$data):string
    {
        $status = ['紧急','低','中','高'];
        return $status[$data['state']];
    }

    /**
     * 付款方式
     * @param int|string $value
     * @param array $data
     * @return string
     */
    public function getPaytextAttr($value,$data):string
    {
        switch ($data['pay_type']) {
            case 1:
                return '线上支付';
                break;
            case 2:
                return '现金付款';
                break;
            case 3:
                switch ($data['keep']) {
                    case 1:
                       return '记账';
                       break;
                    case 2:
                       return '免单';
                       break;
                    case 3:
                       return '记账付款';
                       break;
                   default:
                       return '欠款';
                       break;
                }
                break;
            default:
                return '待确认';
                break;
        }
    }  

    /**
     * 服务项目
     * @param int|string $value
     * @param array $data
     * @return string
     */
    public function getItemsAttr($value,$data)
    {
        return $data['service_id'] ? WorkstarItems::whereIn('id',$data['service_id'])->select() : '';
    }


    /**
     * 订单状态
     *
     * @param int|string $value
     * @param array $data
     * @return string
     */
    public function getStateTextAttr($value,$data):string
    {
        if($data['keep'] == 1){
            return '记';
        }
        if($data['keep'] == 2){
            return '免';
        }
        if($data['pay_type'] == 3 && $data['keep'] != 3){
            return '欠';
        }
        return '';
    }



    //搜索
    public function searchKeywordAttr($query, $value, $data){
        if(!empty($value)){
            if(validate()->isMobile($value)){
                $query->where('phone','=', $value);
            }else{
                $query->where('order_no','like','%'.$value.'%');
            }
        }
    }

    //搜索
    public function searchNameAttr($query, $value, $data){
        if(!empty($value)){
            $query->where('order_no|product_name','like','%'.$value.'%');
        }
    }
}