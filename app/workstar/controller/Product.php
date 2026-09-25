<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 产品管理
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarProduct;
use app\workstar\model\WorkstarTask;
use app\workstar\model\WorkstarCategory;
use app\workstar\model\WorkstarBrand;
use app\workstar\model\WorkstarSale;

class Product extends Common{

    protected $method = ['sort' => 'post','save' => 'post'];

    /**
     * 添加订单
     */
    public function save(int $id = 0){
        $data = [
            'apps_id'     => $this->request->apps->id,
            'brand_id'    => $this->request->param('brand_id/d'),
            'category_id' => $this->request->param('category_id/d'),
            'number'      => $this->request->param('number/s'),
            'title'       => $this->request->param('title/s'),
            'model'       => $this->request->param('model/s'),
            'note'        => $this->request->param('note/s')
        ];
        $this->validate($data,'Product.edit');
        $id ? WorkstarProduct::apps()->where(['id' => $id])->update($data) : WorkstarProduct::create($data);
        return enjson(200,['url' => (string)url('product/index')]);
    }

    //列表
    public function index(){
        $type    = $this->request->param('type/d',0);
        $keyword = $this->request->param('keyword/s');
        switch ($type) {
            case 1:
                $condition['is_lock'] = 0;
                break;
            case 2:
                $condition['is_lock'] = 1;
                break;
        }
        $view['lists']   = WorkstarProduct::apps()->where($condition??[])->withSearch(['title'],['title' => $keyword])->order('id desc')->paginate($this->pages);
        $view['keyword'] = $keyword;
        return view()->assign($view);
    }

    //编辑
    public function edit(int $id = 0){
        $view['info']     = WorkstarProduct::apps()->where(['id' => $id])->find();
        $view['category'] = WorkstarCategory::apps()->field('id,title')->order('sort desc,id desc')->select()->toArray();
        $view['brand']    = WorkstarBrand::apps()->field('id,title')->order('sort desc,id desc')->select()->toArray();
        $this->bread([['name' =>'产品管理'],['name' =>'产品编辑']]);
        return view()->assign($view);
    }

    //排序
    public function sort(){
        $this->validate($this->param,'Common.sort');
        WorkstarProduct::apps()->where(['id' => $this->param['id']])->update(['sort' => $this->param['sort']]);
        return enjson();
    }

    //删除
    public function delete(int $id){
        $rel = WorkstarProduct::apps()->find($id);
        if($rel->is_lock){
            $rel->sort    = 0;
            $rel->is_lock = 0;
            $rel->save();
        }else{
            $task = WorkstarTask::where(['product_id' => $id])->field('id')->find();
            $sale = WorkstarSale::where(['product_id' => $id])->field('id')->find();
            if(empty($task) && empty($sale)){
                $rel->delete();
            }else{
                $rel->sort    = -1;
                $rel->is_lock = 1;
                $rel->save();
            }
        }
        return enjson(200);
    }
}