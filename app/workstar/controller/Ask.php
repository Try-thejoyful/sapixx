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
use app\workstar\model\WorkstarAsk;
use app\workstar\model\WorkstarAskCate;

class Ask extends Common{

    /**
     * 列表
     */
    public function index(){
        $view['keyword']  = $this->request->param('keyword');
        $view['lists'] = WorkstarAsk::apps()->withSearch(['title'],['title' => $view['keyword']])->order('is_top desc,sort desc,update_time desc')->paginate($this->pages);
        return view()->assign($view);
    }

    //编辑
    public function edit(){
        if(IS_POST){
            $param = [
                'id'                => $this->request->param('id/d'),
                'category_id'       => $this->request->param('category_id/d'),
                'img'               => $this->request->param('img/s'),
                'title'             => $this->request->param('title/s'),
                'note'              => $this->request->param('note/s'),
                'content'           => $this->request->param('content/s'),
                'answer'            => $this->request->param('answer/s'),
                'member_miniapp_id' => $this->request->weapp->id,
            ];
            $this->validate($param,'Ask.edit');
            $result = WorkstarAsk::edit($param);
            return enjson($result?200:0,['url'=>(string)url('ask/index')]);
        }else{
            $view['info']     = WorkstarAsk::where(['id' => $this->request->param('id/d'),'member_miniapp_id' => $this->request->weapp->id])->find();
            $view['category'] = WorkstarAskCate::where(['member_miniapp_id' => $this->request->weapp->id])->order('sort desc,id desc')->select();
            $view['breadcrumb'] = [['name' =>'知识管理','url' => (string)url('ask/index')],['name' =>'编辑知识']];
            return view()->assign($view);
        }
    }

    /**
     * 排序
     */
    public function sort(){
        if(IS_AJAX){
            $data = [
                'sort' => $this->request->param('sort/d'),
                'id'   => $this->request->param('id/d'),
            ];
            $this->validate($data,'ask.sort');
            $result = WorkstarAsk::update(['sort' => $data['sort'],'id' => $data['id']]);
            return enjson($result?200:0);
        }
    }

    //删除
    public function delete(int $id){
        return enjson(WorkstarAsk::destroy($id)?200:0);
    }

    /**
     * 推荐
     * @param integer $id 用户ID
     */
    public function isAd(int $id){
        return enjson(WorkstarAsk::ad($id)?200:0);
    }

    /**
     * 置顶
     * @param integer $id 用户ID
     */
    public function isTop(int $id){
        return enjson(WorkstarAsk::top($id)?200:0);
    }
}