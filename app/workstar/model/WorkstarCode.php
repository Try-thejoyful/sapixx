<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 产品便民
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarCode extends BaseModel{

    /**
     * 产品信息
     * @return void
     */
    public function sale(){
        return $this->hasOne('WorkstarSale','id','sale_id');
    }


    //添加或编辑
    public static function edit($param){
        $data['code']    = $param['code'];
        $data['sale_id'] = $param['sale_id'];
        if(empty($param['id'])){
            $data['member_miniapp_id'] = $param['member_miniapp_id'];
            return self::create($data);
        }else{
            return self::update($data,['id'=>(int)$param['id']]);
        }
    } 
}