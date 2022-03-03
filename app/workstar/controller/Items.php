<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 服务项目
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarItems;
use app\workstar\model\WorkstarTask;

class Items extends Common{


    /**
     * 列表
     */
    public function index(){

        $view['lists'] = WorkstarItems::apps()->order('sort desc,id desc')->paginate($this->pages);
        return view()->assign($view);
    }
    

    //编辑
    public function edit(){
        if(IS_AJAX){
            $data = [
                'id'       => $this->request->param('id/d'),
                'title'    => $this->request->param('title/s'),
                'point'    => $this->request->param('point/d'),
                'hour'     => $this->request->param('hour/d'),
                'price'    => $this->request->param('price/f', 0),
                'weapp_id' => $this->request->weapp->id
            ];
            $this->validate($data,'Ask.cate');
            $result = WorkstarItems::edit($data);
            return enjson($result?200:0);
        }else{
            $view['info'] = WorkstarItems::apps()->where(['id' => $this->request->param('id/d')])->find();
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
            $result = WorkstarItems::update(['sort'=>$data['sort'],'id' => $data['id']]);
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
            $result = WorkstarItems::update(['title'=>$data['title'],'id' => $data['id']]);
            return enjson($result?200:0);
        }
    }

    //删除
    public function delete(int $id){
        $goods = WorkstarTask::apps()->where('','exp','FIND_IN_SET('.$id.',service_id)')->find();
        if($goods){
            return enjson(403,'删除失败,栏目中还包含产品');
        }
        return enjson(WorkstarItems::destroy($id)?200:0);
    }
}