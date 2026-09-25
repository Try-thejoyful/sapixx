<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 产品栏目
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarProduct;
use app\workstar\model\WorkstarCategory;
use app\workstar\model\WorkstarSale;

class Category extends Common{
    
    protected $method = ['sort' => 'post','save' => 'post'];

    //保存
    public function save(){
        $data = [
            'id'        => $this->request->param('id/d'),
            'title'     => $this->request->param('title/s'),
            'sort'      => $this->request->param('sort/d',0),
            'apps_id'   => $this->request->apps->id
        ];
        $this->validate($data,'Common.cate');
        return enjson(WorkstarCategory::edit($data)?200:0);
    }

    //列表
    public function index(){
        $view['lists'] = WorkstarCategory::apps()->order('sort desc,id desc')->paginate($this->pages);
        return view()->assign($view);
    }

    //编辑
    public function edit(){
        $view['info'] = WorkstarCategory::apps()->find($this->request->param('id/d',0));
        return view()->assign($view);
    }

    //排序
    public function sort(){
        $this->validate($this->param,'Common.sort');
        WorkstarCategory::apps()->where(['id' => $this->param['id']])->update(['sort' => $this->param['sort']]);
        return enjson();
    }

    //删除
    public function delete(int $id){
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