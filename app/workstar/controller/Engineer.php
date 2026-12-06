<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * @copyright Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link  https://www.sapixx.com
 * @todo 工程师管理
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarTask;

class Engineer extends Common{

    protected $method = ['sort' => 'post','save' => 'post','selectEngineer' => 'post'];

    //保存内容
    public function save(){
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
            return enjson(403,'用户已存在');
        }
        $data['id'] ? WorkstarEngineer::update($data) : WorkstarEngineer::create($data);
        return enjson(200,['url' => (string)url('engineer/index')]);
    }

    //列表
    public function index(){
        $view['lists'] = WorkstarEngineer::apps()->with('user')->order('sort desc,id desc')->paginate($this->pages);
        return view()->assign($view);
    }

    //编辑或添加
    public function edit(){
        $view['info'] = WorkstarEngineer::apps()->find($this->request->param('id/d',0));
        if($view['info']){
            $view['placeholder'] = json_encode($view['info']->user);
        }
        $this->bread([['name'=>'App配置'],['name'=>'员工管理']]);
        return view()->assign($view);
    }  

    //排序
    public function sort(){
        $this->validate($this->param,'Common.sort');
        WorkstarEngineer::apps()->where(['id' => $this->param['id']])->update(['sort' => $this->param['sort']]);
        return enjson();
    }

    //删除
    public function delete(int $id){
        $rel = WorkstarEngineer::apps()->find($id);
        if($rel->is_delete){
            $rel->sort = 0;
            $rel->is_delete = 0;
            $rel->save();
        }else{
            $task = WorkstarTask::whereOr(['engineer_id' => $id,'coordination_id' => $id])->field('id')->find();
            if($task){
                $rel->sort = -1;
                $rel->is_delete = 1;
                $rel->save();
            }else{
                $rel->delete();
            }
        }
        return enjson(200);
    }
}