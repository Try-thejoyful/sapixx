<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @api  产品管理
 */
namespace app\workstar\api\v1_0;
use base\ApiController;
use app\workstar\model\WorkstarSale;
use app\workstar\model\WorkstarGuest;
use app\workstar\model\WorkstarProduct;

class Sale extends ApiController{

    //访问控制
    protected $middlewares = ['app\workstar\middleware\Engineer' => ['except' => ['index','find']]];
    protected $acl         = ['index','edit'];
    //访问类型
    protected $method      = ['edit'=>'post'];
    
    //客户产品
    public function index(){
        $param = $this->request->only(['id' => 0,'category_id' => 0,'brand_id' => 0,'keyword' => '']);
        $this->validate($param,'Guest.sale');
        $condition = [];
        if (empty($param['id'])) {
            $guest = WorkstarGuest::apps()->uid()->field('id')->find();
            if(empty($guest)){
                return enjson(204);
            }
            $condition['guest_id'] = $guest->id;
        }else{
            $condition['guest_id'] = $param['id'];
        }
        if (!empty($param['brand_id'])) {
            $condition['brand_id'] = intval($param['brand_id']);
        }
        if (!empty($param['category_id'])) {
            $condition['category_id'] = intval($param['category_id']);
        }
        $rel = WorkstarSale::apps()->with(['category','brand','guest'])->where($condition)->withSearch(['title'],['title' => $param['keyword']])
        ->field('id,category_id,guest_id,brand_id,code,title,sale_date,exp_date,model')
        ->order('sort desc,id desc')->page($this->page,10)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    //产品详情
    public function find(){
        $id = $this->request->param('id/d',0);
        if(!$id) return enjson(204);
        $this->validate(['ids' => $id],'Task.ids');
        $rel = WorkstarSale::apps()->with(['category','brand','guest','product'])->where(['id' => $id])->find();
        return enjson(empty($rel)?204:200,$rel);
    }

    //添加订单
    public function edit(){
        $param = [
            'id'         => $this->request->param('id/d',0),
            'guest_id'   => $this->request->param('guest_id/d'),
            'product_id' => $this->request->param('product_id/d'),
            'sale_date'  => $this->request->param('sale_date/s'),
            'exp_date'   => $this->request->param('exp_date/s'),
            'title'      => $this->request->param('title/s'),
            'model'      => $this->request->param('model/s'),
            'note'       => $this->request->param('note/s',''),
        ];
        $this->validate($param,'Product.sale');
        $guest = WorkstarGuest::apps()->where(['id' => $param['guest_id']])->find();
        if(empty($guest)){
            return enjson(403,'客户不存在');
        }
        $product = WorkstarProduct::apps()->where(['id' => $param['product_id']])->find();
        if(empty($product)){
            return enjson(0,'产品不存在');
        }
        $data['title']       = $param['title'];
        $data['model']       = $param['model'];
        $data['note']        = $param['note'];
        $data['sale_date']   = $param['sale_date']?strtotime($param['sale_date']):time();
        $data['exp_date']    = strtotime($param['exp_date']);
        if(empty($param['id'])){
            $data['category_id'] = $product->category_id;
            $data['brand_id']    = $product->brand_id;
            $data['product_id']  = $product->id;
            $data['apps_id']     = $this->request->apps->id;
            $data['guest_id']    = $guest->id;
            $result = WorkstarSale::create($data);
            $id = $result->id;
        }else{
            WorkstarSale::apps()->where(['id' => $param['id']])->update($data);
            $id = $param['id'];
        }
        $result = WorkstarSale::apps()->with(['category','brand','guest','product'])->where(['id' => $id])->find();
        return enjson(200,$result);
    }
}