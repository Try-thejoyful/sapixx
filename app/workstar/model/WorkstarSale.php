<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 客户产品
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarSale extends BaseModel
{
 
    //客户
    public function guest(){
        return $this->hasOne('WorkstarGuest','id','guest_id');
    }  
    
    //类型
    public function category(){
        return $this->hasOne('WorkstarCategory','id','category_id');
    }

    //品牌
    public function brand(){
        return $this->hasOne('WorkstarBrand','id','brand_id');
    }

    //产品
    public function product(){
        return $this->hasOne('WorkstarProduct','id','product_id');
    }

    /**
     * 搜索
     * @param object $query
     * @param mixed $value
     * @param array $data
     * @return void
     */
    public function searchTitleAttr(object $query, mixed $value, array $data): void{
        if(!empty($value)){
            $query->where('title','like',  '%'.$value .'%');
        }
    }

    /**
     * 新增更新服务ID
     * @param object $sale
     * @return void
     */
    public static function onAfterInsert(object $sale)
    {
        $sale->code = uuid(0,false,'QR');
        $sale->save();
        WorkstarCode::edit(['apps_id' => $sale->apps_id,'code' => $sale->code,'sale_id' => $sale->id]);
    }
}