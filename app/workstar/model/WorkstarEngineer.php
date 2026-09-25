<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 工程师管理
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarEngineer extends BaseModel{

    /**
     * 搜索
     * @param object $query
     * @param mixed $value
     * @return void
     */
    public function searchTitleAttr(object $query, mixed $value): void{
        if(!empty($value)){
            $query->where('title|phone','like',  '%'.$value .'%');
        }
    }

    /**
     * 员工身份
     * @param mixed $value
     * @param array $data
     * @return string|null
     */
    public function getLevelTextAttr(mixed $value, array $data): ?string
    {
        $status = ['工程师','派单员','审单员','管理员'];
        return $status[$data['level']];
    }

    //工单关联统计
    public function Task(){
        return $this->hasOne('WorkstarTask','engineer_id','id');
    }

}