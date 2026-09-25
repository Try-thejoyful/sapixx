<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @api 栏目管理
 */
namespace app\workstar\api\v1_0;
use app\workstar\model\WorkstarCategory;
use app\workstar\model\WorkstarProduct;
use app\workstar\model\WorkstarSale;
use base\ApiController;

class Category extends ApiController{

    protected $middlewares = ['app\workstar\middleware\Engineer'];
    protected $acl         = ['index','find','edit','act'];
    protected $method      = ['edit' => 'post'];

    //列表
    public function index(){
        $lists = WorkstarCategory::apps()->page($this->page,10)->order('sort desc,id desc')->select();
        return enjson($lists->isEmpty()?204:200,$lists);
    }

    //编辑
    public function find(){
        $rel  = WorkstarCategory::apps()->where(['id' => $this->request->param('id/d')])->find();
        return enjson($rel?200:204,$rel);
    }

    //编辑
    public function edit(){
        $data = [
            'id'      => $this->request->param('id/d',0),
            'title'   => $this->request->param('title/s'),
            'sort'    => $this->request->param('sort/d',0),
            'apps_id' => $this->request->apps->id,
        ];
        $this->validate($data,'Common.cate');
        $result = WorkstarCategory::edit($data);
        return enjson($result?200:0);
    }

    //删除
    public function act(int $id){
        $rel = WorkstarCategory::apps()->find($id);
        if($rel->is_delete){
            $rel->sort      = 0;
            $rel->is_delete = 0;
            $rel->save();
        }else{
            $product = WorkstarProduct::where(['category_id' => $id])->field('id')->find();
            $sale    = WorkstarSale::where(['category_id' => $id])->field('id')->find();
            if($product || $sale){
                $rel->sort      = -1;
                $rel->is_delete = 1;
                $rel->save();
            }else{
                $rel->delete();
            }
        }
        return enjson(200);
    }
}