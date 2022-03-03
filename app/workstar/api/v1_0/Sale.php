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
use app\workstar\model\WorkstarSale;
use app\workstar\model\WorkstarTask;
use app\workstar\model\WorkstarCode;
use app\workstar\model\WorkstarGuest;
use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarProduct;

class Sale extends Api{

    //登录的用户才允许访问
    protected $middleware = ['apiAuth'];

    /**
     * 列表
     */
    public function index(){
        $param = $this->request->only(['keyword' => '','category_id','brand_id','guest_id','page' => 1]);
        app('api')->apiSign($param);
        $condition = [];
        if (!empty($param['brand_id'])) {
            $condition['brand_id']   = $param['brand_id'];
        }
        if (!empty($param['category_id'])) {
            $condition['category_id'] = $param['category_id'];
        }
        //判断是否工程师
        if (WorkstarEngineer::isAuth($this->request->user->id,0)) {
           if(isset($param['guest_id'])){
               $condition['guest_id'] = $param['guest_id'];
           }else{
                $rel = WorkstarGuest::uid()->find();
                if (empty($rel)) {
                    return enjson(204);
                }
                $condition['guest_id'] = $rel->id;
           }
        }else{
            $rel = WorkstarGuest::uid()->find();
            if (empty($rel)) {
                return enjson(204);
            }
            $condition['guest_id'] = $rel->id;
        }
        
        $rel = WorkstarSale::app()->with(['brand','category'])->where($condition)->withSearch(['title'],['title' => $param['keyword']])->order('sort desc,id desc')->page($this->page,10)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }
      
    /**
     * 产品详情
     */
    public function find(){
        $param = $this->request->only(['id' => 0,'code']);
        app('api')->apiSign($param);
        if(empty($param['code'])){
            $condition['id'] = $param['id'];
        }else{
            $condition['code'] = $param['code'];
        }
        $rel = WorkstarSale::app()->with(['category','brand','guest'])->where($condition)->find();
        return enjson(empty($rel)?204:200,$rel);
    }

    /**
     * 添加订单
     */
    public function edit(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        if(IS_POST){
            $data = [
                'id'                => $this->request->param('id/d'),
                'guest_id'          => $this->request->param('guest_id/d'),
                'product_id'        => $this->request->param('product_id/d'),
                'sale_date'         => $this->request->param('sale_date/s'),
                'exp_date'          => $this->request->param('exp_date/s'),
                'title'             => $this->request->param('title/s'),
                'model'             => $this->request->param('model/s'),
                'note'              => $this->request->param('note/s'),
            ];
            app('api')->apiSign($data);
            $data['member_miniapp_id'] = $this->request->weapp->id;
            $this->validate($data,'Product.sale');
            $guest = WorkstarGuest::app()->where(['id' => $data['guest_id']])->find();
            if(empty($guest)){
                return enjson(0,'客户不存在');
            }
            $product = WorkstarProduct::app()->where(['id' => $data['product_id']])->find();
            if(empty($product)){
                return enjson(0,'产品不存在');
            }
            $data['sale_date']   = $data['sale_date'] ? strtotime($data['sale_date']) : time();
            $data['exp_date']    = strtotime($data['exp_date']);
            $data['category_id'] = $product->category_id;
            $data['brand_id']    = $product->brand_id;
            $data['guest_id']    = $guest->id;
            if(empty($data['id'])){
                $result = WorkstarSale::create($data);
            }else{
                $result = WorkstarSale::app()->where(['id' => $data['id']])->update($data);
            }
            return enjson($result?200:403,'',$result);
        }
    }

    //删除
    public function delete(int $id){
        app('api')->apiSign(['id' => $id]);
        $rel = WorkstarTask::where(['sale_id' => $id])->find();
        if($rel){
            return enjson(403,'客户产品已有记录,禁止删除'); 
        }
        $result = WorkstarSale::app()->where(['id' => $id])->delete();
        return enjson($result?200:403,'操作成功');
    }
}