<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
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

    //搜索
    public function searchTitleAttr($query, $value, $data){
        if(!empty($value)){
            $query->where('title','like',  '%'.$value .'%');
        }
    }

    /**
     * 新增更新服务ID
     * @param string $data
     * @return void
     */
    public static function onAfterInsert($data)
    {
        if(empty($data->code)){
            $data->code = order_no('WS'); //产品编码
            $data->save();
            WorkstarCode::edit(['member_miniapp_id' => $data->member_miniapp_id,'code' => $data->code,'sale_id' => $data->id]);
        }else{
            $code = WorkstarCode::where(['member_miniapp_id' => $data->member_miniapp_id,'code' => $data->code])->find();
            if(empty($code) || $code->sale_id > 0){
                $data->code = ''; //清空填写的编码
                $data->save();
                return;
            }
            $code->sale_id = $data->id;
            $code->save();
        }
    }
}