<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 备件管理
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarFittings extends BaseModel
{
   
    //类型
    public function category(){
        return $this->hasOne('WorkstarCategory','id','category_id');
    }

    //品牌
    public function brand(){
        return $this->hasOne('WorkstarBrand','id','brand_id');
    }

    //搜索
    public function searchTitleAttr($query, $value, $data){
        if(!empty($value)){
            $query->where('title','like',  '%'.$value .'%');
        }
    }
}