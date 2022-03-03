<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 知识库管理
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarProduct;
use app\workstar\model\WorkstarCategory;

class Category extends Common{


    /**
     * 列表
     */
    public function index($parent_id = 0){
        $view['lists'] = WorkstarCategory::apps()->where(['parent_id' => $parent_id])->order('sort desc,id desc')->paginate($this->pages);
        $view['parent_id'] = $parent_id;
        return view()->assign($view);
    }
    

    //编辑
    public function edit(){
        if(IS_AJAX){
            $data = [
                'id'        => $this->request->param('id/d'),
                'parent_id' => $this->request->param('parent_id/d'),
                'title'     => $this->request->param('title/s'),
                'weapp_id'  => $this->request->weapp->id
            ];
            $this->validate($data,'Ask.cate');
            $result = WorkstarCategory::edit($data);
            return enjson($result?200:0);
        }else{
            $view['info'] = WorkstarCategory::apps()->where(['id' => $this->request->param('id/d')])->find();
            $view['parent_id'] =  $this->request->param('parent_id/d',0);
            return view()->assign($view);
        }
    }

    /**
     * 排序
     */
    public function sort(){
        if(IS_POST){
            $data = [
                'sort' => $this->request->param('sort/d'),
                'id'   => $this->request->param('id/d'),
            ];
            $this->validate($data,'Ask.sort');
            $result = WorkstarCategory::update(['sort'=>$data['sort'],'id' => $data['id']]);
            return enjson($result?200:0);
        }
    }

    /**
     * 修改名称
     */
    public function change(){
        if(IS_POST){
            $data = [
                'title' => $this->request->param('sort/s'),
                'id'   => $this->request->param('id/d'),
            ];
            $this->validate($data,'Ask.cate');
            $result = WorkstarCategory::update(['title'=>$data['title'],'id' => $data['id']]);
            return enjson($result?200:0);
        }
    }

    //删除
    public function delete(int $id){
        $goods = WorkstarProduct::apps()->where(['category_id' => $id])->find();
        if($goods){
            return enjson(403,'删除失败,栏目中还包含产品');
        }
        return enjson(WorkstarCategory::destroy($id)?200:0);
    }
}