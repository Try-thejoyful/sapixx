<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @api 工程师
 */
namespace app\workstar\api\v1_0;
use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarTask;
use base\ApiController;

class Engineer extends ApiController{

    //访问控制
    protected $middlewares = ['app\workstar\middleware\Engineer'];
    protected $acl         = ['index','find','edit','lists'];
    protected $method      = ['edit' => 'post'];

    /**
     * 工程师列表
     */
    public function index(){
        $keyword = $this->request->param('keyword');
        $rel  = WorkstarEngineer::apps()->with(['user'])->where(['is_delete' => 0])->append(['leveltext'])->withSearch(['title'],['title' => $keyword])->page($this->page,10)->order('sort desc,id desc')->select();
        return enjson($rel ? 200 : 204,$rel);
    }

    /**
     * 工程师列表
     */
    public function lists(){
        $keyword = $this->request->param('keyword');
        $rel  = WorkstarEngineer::apps()->with(['user'])->append(['leveltext'])->withSearch(['title'],['title' => $keyword])->page($this->page,10)->order('sort desc,id desc')->select();
        return enjson($rel ? 200 : 204,$rel);
    }

    //编辑
    public function find(){
        $rel  = WorkstarEngineer::apps()->with(['user'])->append(['leveltext'])->where(['id' => $this->request->param('id/d')])->find();
        return enjson($rel?200:204,$rel);
    }

    /**
     * 编辑或添加
     * @return void
     */
    public function edit(){
        $data = [
            'id'         => $this->request->param('id/d',0),
            'uid'        => $this->request->param('uid/d'),
            'level'      => $this->request->param('level/d'),
            'title'      => $this->request->param('title/s'),
            'phone'      => $this->request->param('phone/s'),
            'occupation' => $this->request->param('occupation/s'),
            'about'      => $this->request->param('about/s'),
            'apps_id'    => $this->request->apps->id,
        ];
        $this->validate($data,'Engineer.edit');
        $condition[] = ['uid','=',$data['uid']];
        if($data['id']){
            $condition[] =['id','<>',$data['id']];
        }
        $info = WorkstarEngineer::apps()->where($condition)->find();
        if($info){
            return enjson(403,'禁止重复Bind WeChatID');
        }
        $data['id'] ? WorkstarEngineer::update($data) : WorkstarEngineer::create($data);
        return enjson(200);
    }

    //删除
    public function act(int $id){
        $rel = WorkstarEngineer::apps()->find($id);
        if($rel->is_delete){
            $rel->sort      = 0;
            $rel->is_delete = 0;
            $rel->save();
        }else{
            $task = WorkstarTask::whereOr(['engineer_id' => $id,'coordination_id' => $id])->field('id')->find();
            if($task){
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