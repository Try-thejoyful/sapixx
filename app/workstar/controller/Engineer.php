<?php
/**
 * 商业软件,未经授权,禁止商用。
 * @copyright Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.sapixx.com/license.text
 * @link  https://www.sapixx.com
 * @todo 工程师管理
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarEngineer;

class Engineer extends Common{

    /**
     * 列表
     */
    public function index(){
        $view['lists'] = WorkstarEngineer::apps()->order('sort desc,id desc')->paginate(20);
        return view()->assign($view);
    }

    /**
     * 编辑或添加
     * @return void
     */
    public function edit(){
        if(IS_POST){
            $data = [
                'id'                => $this->request->param('id/d',0),
                'uid'               => $this->request->param('uid/d'),
                'level'             => $this->request->param('level/d'),
                'title'             => $this->request->param('title/s'),
                'phone'             => $this->request->param('phone/s'),
                'occupation'        => $this->request->param('occupation/s'),
                'about'             => $this->request->param('about/s'),
                'member_miniapp_id' => $this->request->weapp->id,
            ];
            $this->validate($data,'Engineer.edit');
            $info = WorkstarEngineer::apps()->where(['uid' => $data['uid']])->find();
            if(!empty($info) && $info->level != $data['level'] && empty($data['id'])){
                return enjson(0,'用户已存在');
            }
            if(empty($data['id'])){
                $result = WorkstarEngineer::create($data);
            }else{
                $result = WorkstarEngineer::update($data);
            }
            return enjson($result?200:0,'操作成功');
        }else{
            $view['info'] = WorkstarEngineer::apps()->where(['id' => $this->request->param('id/d',0)])->find();
            return view()->assign($view);
        }
    }

    /**
     * 排序
     */
    public function sort(){
        if(IS_POST){
            $data = [
                'sort' => $this->request->param('sort/d',0),
                'id'   => $this->request->param('id/d'),
            ];
            $this->validate($data,'Ask.sort');
            $result = WorkstarEngineer::apps()->where(['id' => $data['id']])->update(['sort' => $data['sort']]);
            return enjson($result?200:0,'操作成功');
        }
    }

    //删除
    public function delete(int $id){
        $result = WorkstarEngineer::apps()->where(['id' => $id])->delete();
        return enjson($result?200:0,'操作成功');
    }
}