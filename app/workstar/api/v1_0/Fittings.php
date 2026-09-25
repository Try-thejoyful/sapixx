<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @api  备件管理
 */
namespace app\workstar\api\v1_0;
use base\ApiController;
use app\workstar\model\WorkstarFittings;

class Fittings extends ApiController{

    //访问控制
    protected $middlewares = ['app\workstar\middleware\Engineer'];
    protected $acl         = ['edit'];
    //需要登录的method
    protected $method      = ['edit' => 'post'];

    //列表
    public function index(){
        $param = $this->request->only(['keyword' => '','category_id','brand_id']);
        $condition = [];
        if (!empty($param['brand_id'])) {
            $condition['brand_id']    = (int)$param['brand_id'];
        }
        if (!empty($param['category_id'])) {
            $condition['category_id'] = (int)$param['category_id'];
        }
        $rel = WorkstarFittings::apps()->with(['category','brand'])->where($condition)->withSearch(['title'],['title' => $param['keyword']])->order('sort desc,id desc')->page($this->page,10)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    //产品详情
    public function find(){
        $id = $this->request->param('id/d',0);
        $this->validate(['ids' => $id],'Task.ids');
        $rel = WorkstarFittings::apps()->with(['category','brand'])->where(['id' => $id])->find();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    //添加订单
    public function edit(){
        $data = [
            'id'          => $this->request->param('id/d'),
            'brand_id'    => $this->request->param('brand_id/d'),
            'category_id' => $this->request->param('category_id/d'),
            'number'      => $this->request->param('number/s'),
            'title'       => $this->request->param('title/s'),
            'model'       => $this->request->param('model/s'),
            'price'       => $this->request->param('price/f',0),
            'note'        => $this->request->param('note/s','')
        ];
        $this->validate($data,'Product.edit');
        if($data['id']){
            WorkstarFittings::apps()->where(['id' =>$data['id']])->update($data);
        }else{
            $data['apps_id'] = $this->request->apps->id;
            WorkstarFittings::create($data);
        }
        return enjson(200);
    }
}