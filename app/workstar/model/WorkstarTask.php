<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 工单
 */
namespace app\workstar\model;
use base\BaseModel;
use util\Ary;

class WorkstarTask extends BaseModel {

    protected function getOptions(): array {
        return [
            'autoWriteTimestamp' => true,
        ];
    }
    
    /**
     * 客户
     */
    public function guest() {
        return $this->hasOne('WorkstarGuest', 'id', 'guest_id');
    }

    /**
     * 通过工程师的ID来判断
     */
    public function engineer() {
        return $this->hasOne('WorkstarEngineer', 'id', 'engineer_id')->field('id,title,occupation,level');
    }

    /**
     * 协同人
     */
    public function coordination() {
        return $this->hasOne('WorkstarEngineer', 'id', 'coordination_id')->field('id,title,occupation,level');
    }

    /**
     * 服务方式
     */
    public function method() {
        return $this->hasOne('WorkstarMethod', 'id', 'method_id');
    }

    /**
     * 工单流转
     */
    public function process() {
        return $this->hasMany('WorkstarProcess', 'task_id', 'id')->order('create_time');
    }

    /**
     * 微信用户
     */
    public function sale() {
        return $this->hasOne('WorkstarSale', 'id', 'sale_id');
    }

    /**
     * 预计服务时间
     * @param mixed $value
     * @return string
     * */
    public function getServiceTimeAttr(mixed $value): string {
        return $value ? date('Y-m-d H:i', $value) : '';
    }

    /**
     * 接单时间
     * @param mixed $value
     * @return string
     * */
    public function getAcceptTimeAttr(mixed $value): string {
        return $value ? date('Y-m-d H:i', $value) : '';
    }

    /**
     * 签到时间
     * @param mixed $value
     * @return string
     * */
    public function getSignTimeAttr(mixed $value): string {
        return $value ? date('Y-m-d H:i', $value) : '';
    }

    /**
     * 解决完成时间
     * @param mixed $value
     * @return string
     * */
    public function getFinishTimeAttr(mixed $value): string {
        return $value ? date('Y-m-d H:i', $value) : '';
    }

    /**
     * 服务项目
     * @param mixed $value
     * @return mixed
     */
    public function setItemsIdsAttr(mixed $value): mixed {
        return $value ? Ary::array_int($value) : '';
    }

    /**
     * 服务项目
     * @param mixed $value
     * @param array $data
     * @return mixed
     */
    public function getItemsAttr(mixed $value, array $data): mixed {
        return $data['items_ids'] ? WorkstarItems::whereIn('id', $data['items_ids'])->field('id,price,title')->order('sort desc,id desc')->select() : '';
    }

    /**
     * 报修方式
     * @param mixed $value
     * @param array $data
     * @return string
     */
    public function getReportTextAttr(mixed $value, array $data): string {
        $status = ['快速报修', '扫码报修', '现砀工单', '到店工单'];
        return $status[$data['report_type']];
    }

    /**
     * 订单状态
     * @param mixed $value
     * @param array $data
     * @return string
     */
    public function getStateTextAttr(mixed $value, array $data): string {
        if ($data['is_lock']) {
            return '已终止';
        }
        if ($data['is_solve']) {
            return '未解决';
        }
        if ($data['type'] == 2) {
            return $this->getPaytextAttr($value, $data);
        }
        $status = ['待接单', '已接单', '待结算', '待评价', '已完成', '已取消'];
        return $status[$data['type']];
    }

    /**
     * 付款方式(keep 2/3禁止创建工单)
     * @param mixed $value
     * @param array $data
     * @return string
     */
    public function getPaytextAttr(mixed $value, array $data): string {
        if ($data['is_lock'] || $data['type'] == 5) {
            return '已终止';
        }
        if ($data['type'] <= 1) {
            return '待确认';
        }
        switch ($data['pay_type']) {
        case 1:
            return '微信';
            break;
        case 2:
            return '转账';
            break;
        case 3:
            return '代收';
            break;
        case 4:
            switch ($data['keep']) {
            case 1:
                return '免单';
                break;
            case 2:
                return '欠款';
                break;
            case 3:
                return '坏账';
                break;
            case 4:
                return '免费';
                break;
            default:
                return '记账';
                break;
            }
            break;
        default:
            return '待结算';
            break;
        }
    }

    /**
     * 搜索
     * @param object $query
     * @param mixed $value
     * @param array $data
     * @return void
     */
    public function searchKeywordAttr(object $query, mixed $value, array $data): void {
        if (! empty($value)) {
            if (validate()->isMobile($value)) {
                $query->where('phone', '=', $value);
            } else {
                $query->where('order_no', 'like', '%' . $value . '%')->whereOr('code', 'like', '%' . $value . '%');
            }
        }
    }

    /**
     * 搜索
     * @param object $query
     * @param mixed $value
     * @param array $data
     * @return void
     */
    public function searchNameAttr(object $query, mixed $value, array $data): void {
        if (! empty($value)) {
            $query->where('order_no|product_name', 'like', '%' . $value . '%');
        }
    }
}