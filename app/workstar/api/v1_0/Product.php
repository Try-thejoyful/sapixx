<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @api  产品管理
 */
namespace app\workstar\api\v1;
use app\common\Api;
use app\workstar\model\WorkstarCategory;
use app\workstar\model\WorkstarBrand;
use app\workstar\model\WorkstarProduct;
use app\workstar\model\WorkstarSale;

class Product extends Api{

    //登录的用户才允许访问
    protected $middleware = ['apiAuth'];

    /**
     * 产品分类
     **/
    public function category(){
        app('api')->apiSign();
        $rel = WorkstarCategory::app()->field('id,title')->append(['name','text'])->order('sort desc,id desc')->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    /**
     * 产品品牌
     **/
    public function brand(){
        app('api')->apiSign();
        $rel = WorkstarBrand::app()->field('id,title')->append(['name','text'])->order('sort desc,id desc')->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    /**
     * 列表
     */
    public function index(){
        $param = $this->request->only(['page' => 1,'keyword' => '','is_lock' => '','category_id','brand_id']);
        app('api')->apiSign($param);
        $condition = [];
        if (!empty($param['is_lock'])) {
            $condition['is_lock']         = intval($param['is_lock']);
        }
        if (!empty($param['brand_id'])) {
            $condition['brand_id']    = intval($param['brand_id']);
        }
        if (!empty($param['category_id'])) {
            $condition['category_id'] = intval($param['category_id']);
        }
        $rel = WorkstarProduct::app()->with(['brand','category'])->where($condition)->withSearch(['title'],['title' => $param['keyword']])->order('sort desc,id desc')->page($this->page,10)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }


    /**
     * 产品详情
     */
    public function find(int $id){
        app('api')->apiSign(['id' => $id]);
        $rel = WorkstarProduct::app()->with(['brand','category'])->where(['id' => $id])->find();
        return enjson(empty($rel)?204:200,$rel);
    }

    /**
     * 添加产品
     */
    public function edit(){
        if(IS_POST){
            $data = [
                'id'          => $this->request->param('id/d'),
                'product_id'  => $this->request->param('product_id/d'),
                'brand_id'    => $this->request->param('brand_id/d'),
                'category_id' => $this->request->param('category_id/d'),
                'order_sn'    => $this->request->param('order_sn/s'),
                'title'       => $this->request->param('title/s'),
                'model'       => $this->request->param('model/s'),
                'note'        => $this->request->param('note/s'),
                'is_lock'     => $this->request->param('is_lock/d')
            ];
            $this->validate($data,'Product.edit');
            app('api')->apiSign($data);
            if($data['id']){
                $result = WorkstarProduct::app()->where(['id' => $data['id']])->update($data);
            }else{
                $data['member_miniapp_id'] = $this->request->weapp->id;
                $result = WorkstarProduct::create($data);
            }
            return enjson($result?200:403);
        }
    }

    //删除
    public function delete(int $id){
        app('api')->apiSign(['id' => $id]);
        $rel = WorkstarTask::where(['product_id' => $id])->find();
        if($rel){
            return enjson(403,'产品已有工单记录,禁止删除'); 
        }
        $rel = WorkstarSale::where(['product_id' => $id])->find();
        if($rel){
            return enjson(403,'产品已有销售记录,禁止删除'); 
        }
        $result = WorkstarProduct::app()->where(['id' => $id])->delete();
        return enjson($result?200:403,'操作成功');
    }

    /**
     * 锁定
     * @param integer $id 用户ID
     */
    public function islock(int $id){
        app('api')->apiSign(['id' => $id]);
        $result = WorkstarProduct::app()->where(['id' => $id])->find();
        $result->is_lock = $result->is_lock ? 0 : 1;
        return enjson($result->save()?200:204);
    }
}