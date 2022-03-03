<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 服务方式
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarMethod;
use app\workstar\model\WorkstarTask;

class Method extends Common{


    /**
     * 列表
     */
    public function index(){

        $view['lists'] = WorkstarMethod::apps()->order('sort desc,id desc')->paginate($this->pages);
        return view()->assign($view);
    }
    

    //编辑
    public function edit(){
        if(IS_AJAX){
            $data = [
                'id'       => $this->request->param('id/d'),
                'title'    => $this->request->param('title/s'),
                'ratio'    => $this->request->param('ratio/f'),
                'weapp_id' => $this->request->weapp->id
            ];
            $this->validate($data,'Ask.cate');
            $result = WorkstarMethod::edit($data);
            return enjson($result?200:0);
        }else{
            $view['info'] = WorkstarMethod::apps()->where(['id' => $this->request->param('id/d')])->find();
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
            $result = WorkstarMethod::update(['sort'=>$data['sort'],'id' => $data['id']]);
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
            $result = WorkstarMethod::update(['title'=>$data['title'],'id' => $data['id']]);
            return enjson($result?200:0);
        }
    }

    //删除
    public function delete(int $id){
        $goods = WorkstarTask::apps()->where(['method_id' => $id])->find();
        if($goods){
            return enjson(403,'删除失败,工单中有使用本服务方式');
        }
        return enjson(WorkstarMethod::destroy($id)?200:0);
    }
}