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
use app\workstar\model\WorkstarCategory;
use app\workstar\model\WorkstarBrand;
use app\workstar\model\WorkstarProduct;

class Product extends ApiController{

    //访问控制
    protected $middlewares = ['app\workstar\middleware\Engineer' => ['only' =>['edit']]];
    protected $acl         = ['edit'];
    //请求类型
    protected $method      = ['edit' => 'post'];
    
    //产品列表
    public function index(){
        $param = $this->request->only(['keyword' => '','category_id','brand_id']);
        $condition = [];
        if (!empty($param['brand_id'])) {
            $condition['brand_id'] = intval($param['brand_id']);
        }
        if (!empty($param['category_id'])) {
            $condition['category_id'] = intval($param['category_id']);
        }
        $rel = WorkstarProduct::apps()->with(['brand','category'])->where($condition)->withSearch(['title'],['title' => $param['keyword']])->order('sort desc,id desc')->page($this->page,10)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    //产品分类
    public function category(){
        $rel = WorkstarCategory::apps()->where(['is_delete' => 0])->field('id,title')->append(['name','text'])->order('sort desc,id desc')->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    //产品品牌
    public function brand(){
        $rel = WorkstarBrand::apps()->where(['is_delete' => 0])->field('id,title')->append(['name','text'])->order('sort desc,id desc')->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    //产品详情
    public function find(){
        $id = $this->request->param('id/d',0);
        $this->validate(['ids' => $id],'Task.ids');
        $rel = WorkstarProduct::apps()->with(['brand','category'])->where(['id' => $id])->find();
        return enjson(empty($rel)?204:200,$rel);
    }

    //添加产品
    public function edit(){
        $data = [
            'id'          => $this->request->param('id/d'),
            'brand_id'    => $this->request->param('brand_id/d'),
            'category_id' => $this->request->param('category_id/d'),
            'number'      => $this->request->param('number/s'),
            'title'       => $this->request->param('title/s'),
            'model'       => $this->request->param('model/s'),
            'note'        => $this->request->param('note/s','')
        ];
        $this->validate($data,'Product.edit');
        if($data['id']){
            WorkstarProduct::apps()->where(['id' =>$data['id']])->update($data);
        }else{
            $data['apps_id'] = $this->request->apps->id;
            WorkstarProduct::create($data);
        }
        return enjson(200);
    }
}