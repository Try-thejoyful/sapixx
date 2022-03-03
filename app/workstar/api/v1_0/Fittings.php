<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @api  备件管理
 */
namespace app\workstar\api\v1;
use app\common\Api;
use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarCategory;
use app\workstar\model\WorkstarBrand;
use app\workstar\model\WorkstarFittings;
use app\workstar\model\WorkstarFittingsBill;
use think\facade\Log;

class Fittings extends Api{

    //登录的用户才允许访问
    protected $middleware = ['apiAuth'];

    /**
     * 列表
     */
    public function index(){
        $param = $this->request->only(['keyword' => '','category_id','brand_id','page']);
        app('api')->apiSign($param);
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'工程师无权限管理'); 
        }
        $condition = [];
        if (!empty($param['brand_id'])) {
            $condition['brand_id']    = (int)$param['brand_id'];
        }
        if (!empty($param['category_id'])) {
            $condition['category_id'] = (int)$param['category_id'];
        }
        $rel = WorkstarFittings::app()->with(['category','brand'])->where($condition)->withSearch(['title'],['title' => $param['keyword']])->order('sort desc,id desc')->page($this->page,10)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }


    /**
     * 产品详情
     */
    public function find(int $id){
        app('api')->apiSign(['id' => $id]);
        $rel = WorkstarFittings::app()->with(['category','brand'])->where(['id' => $id])->find();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    /**
     * 添加订单
     */
    public function edit(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,2)){
            return enjson(403,'必须审单员以上权限'); 
        }
        if(IS_POST){
            $data = [
                'id'          => $this->request->param('id/d'),
                'brand_id'    => $this->request->param('brand_id/d'),
                'category_id' => $this->request->param('category_id/d'),
                'order_sn'    => $this->request->param('order_sn/s'),
                'title'       => $this->request->param('title/s'),
                'model'       => $this->request->param('model/s'),
                'note'        => $this->request->param('note/s'),
                'price'       => $this->request->param('price/f',0),
                'is_lock'     => $this->request->param('is_lock/d')
            ];
            $this->validate($data,'Product.edit');
            app('api')->apiSign($data);
            if($data['id']){
                $result = WorkstarFittings::app()->where(['id' => $data['id']])->update($data);
            }else{
                $data['member_miniapp_id'] = $this->request->weapp->id;
                $result = WorkstarFittings::create($data);
            }
            return enjson($result?200:403);
        }
    }

    //删除
    public function delete(int $id){
        app('api')->apiSign(['id' => $id]);
        if(!WorkstarEngineer::isAuth($this->request->user->id,2)){
            return enjson(403,'必须审单员以上权限'); 
        }
        $rel = WorkstarFittingsBill::where(['fittings_id' => $id])->find();
        if($rel){
            return enjson(403,'备件已有使用记录,禁止删除'); 
        }
        $result = WorkstarFittings::app()->where(['id' => $id])->delete();
        return enjson($result?200:403,'操作成功');
    }

    /**
     * 锁定
     * @param integer $id 用户ID
     */
    public function islock(int $id){
        app('api')->apiSign(['id' => $id]);
        if(!WorkstarEngineer::isAuth($this->request->user->id,2)){
            return enjson(403,'必须审单员以上权限'); 
        }
        $result = WorkstarFittings::app()->where(['id' => $id])->find();
        $result->is_lock = $result->is_lock ? 0 : 1;
        return enjson($result->save()?200:204);
    }
}