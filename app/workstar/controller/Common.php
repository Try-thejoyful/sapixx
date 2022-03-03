<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 后台公共调用模块
 */
namespace app\workstar\controller;
use base\TenantController;
use app\common\model\SystemUser;
use app\workstar\model\WorkstarGuest;
use app\workstar\model\WorkstarProduct;

class Common extends TenantController{

    /**
     * 根据用户ID读取前提用户信息
     * @param integer $uid
     */
    public function user(int $uid){
        $result = SystemUser::apps()->field('id,nickname,face,phone_uid,invite_code,create_time')->where(['id' => $uid])->find();
        return enjson($result?202:0,$result);
    }
    
   /**
     * 根据用户ID读取前提用户信息
     * @param integer $uid
     */
    public function guest(int $gid){
        $result = WorkstarGuest::apps()->with(['user'	=> function($query) {
            $query->field('id,nickname,face,phone_uid,invite_code,create_time');
        }])->field('uid,id,title')->where(['id' => $gid])->find();
        return enjson($result?202:0,$result);
    }
 
   /**
     * 读取产品信息
     * @param integer $uid
     */
    public function product(int $product_id){
        $result = WorkstarProduct::apps()->with(['category','brand'])->where(['id' => $product_id])->find();
        return enjson($result?202:0,$result);
    }     
}