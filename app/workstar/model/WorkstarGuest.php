<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 客户管理
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarGuest extends BaseModel
{

    /**
     * 搜索
     * @param object $query
     * @param mixed $value
     * @param array $data
     * @return void
     */
    public function searchTitleAttr(object $query, mixed $value, array $data): void{
        if(!empty($value)){
            $query->where('title|telphone','like','%'.$value.'%');
        }
    }

    /**
     * 员工身份
     * @param mixed $value
     * @param array $data
     * @return string|null
     */
    public function getTypesTextAttr(mixed $value, array $data): ?string
    {
        $status = ['个人','企业','政府'];
        return $status[$data['types']];
    }

    /**
     * 新增更新服务ID
     * @param object $data
     * @return bool
     */
    public static function onAfterInsert(object $data): bool
    {
        $data->number = date('Ymd-Hi').'-'.getcode(6);
        return $data->save();
    }
}