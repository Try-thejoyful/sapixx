<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 工单中心
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarFittingsBill;
use app\workstar\model\WorkstarGuest;
use app\workstar\model\WorkstarTask;
use app\workstar\model\WorkstarSale;

class Guest extends Common{

    protected $method = ['save' => 'post'];

    //保存
    public function save(){
        $data = [
            'id'         => $this->request->param('id/d',0),
            'apps_id'    => $this->request->apps->id,
            'uid'        => $this->request->param('uid/d',0),
            'sign_date'  => $this->request->param('sign_date/s'),
            'types'      => $this->request->param('types/d',0),
            'title'      => $this->request->param('title/s'),
            'liaison'    => $this->request->param('liaison/s'),
            'address'    => $this->request->param('address/s'),
            'telphone'   => $this->request->param('telphone/s'),
            'level'      => $this->request->param('level/s'),
            'notes'      => $this->request->param('notes/s'),
            'longitude'  => $this->request->param('longitude/s'),
            'latitude'   => $this->request->param('latitude/s')
        ];
        $this->validate($data,'Guest.edit');
        $data['sign_date'] = strtotime($data['sign_date']);
        if($data['id']){
            $info = WorkstarGuest::apps()->where(['id' => $data['id']])->find();
            if(empty($info)){
                return enjson(403,'未找到当前客户');
            }
            if($info->uid > 0 && $info->uid =! $data['uid']){
                $user = WorkstarGuest::apps()->where(['uid' => $data['uid']])->find();
                if($user){
                    return enjson(403,'此微信ID已绑定其他客户');
                }
            }else{
                $user = WorkstarGuest::apps()->where([['uid','=',$data['uid']],['id','<>',$data['id']]])->find();
                if($user) {
                    return enjson(403,'请勿重复绑定,每个微信ID仅绑定一个客户');
                }
            }
            WorkstarGuest::update($data);
        }else{
            $info = WorkstarGuest::apps()->where(['uid' => $data['uid']])->find();
            if($info){
                return enjson(403,'请勿重复绑定,每个微信ID仅绑定一个客户');
            }
            $data['number'] = date('Ymd-Hi').'-'.getcode(6);
            WorkstarGuest::create($data);
        }
        return enjson(200,['url' => (string)url('guest/index')]);
    }

    //列表
    public function index(int $types = 0){
        $condition = [];
        switch ($types) {
            case 1:  //个人
                $condition[] = ['types','=','0'];
                $condition[] = ['is_del','=','0'];
                break;
            case 2:  //企业
                $condition[] = ['types','=','1'];
                $condition[] = ['is_del','=','0'];
                break;
            case 3:  //企业
                $condition[] = ['types','=','2'];
                $condition[] = ['is_del','=','0'];
                break;
            case 4: //回收站
                $condition[] = ['is_del','=','1'];
                break;
            default:
                $condition[] = ['is_del','=','0'];
                break;
        }
        $keyword = $this->request->param('keyword');
        $view['lists'] = WorkstarGuest::apps()->where($condition)->withSearch(['title'],['title' => $keyword])->order('id desc')->paginate($this->pages);
        return view()->assign($view);
    }

    //选择客户度
    public function selectGuest(){
        $view['keyword'] = $this->request->param('keyword');
        $view['lists']   = WorkstarGuest::apps()->withSearch(['title'],['title' => $view['keyword']])->order('id desc')->paginate($this->pages);
        return view()->assign($view);
    } 

    //添加订单
    public function edit(int $id = 0){
        $view['info'] = WorkstarGuest::apps()->where(['id' => $id])->find();
        $this->bread([['name' =>'客户列表'],['name' =>'客户编辑']]);
        return view()->assign($view);
    }

    //删除
    public function delete(int $id){
        $rel = WorkstarGuest::apps()->where(['id' => $id])->find();
        if(empty($rel)){
            return enjson(403);
        }
        $task = WorkstarTask::where(['guest_id' => $id])->find();
        $sale = WorkstarSale::where(['guest_id' => $id])->find();
        $bill = WorkstarFittingsBill::where(['guest_id' => $id])->find();
        if(empty($task) && empty($sale) && empty($bill)){
            $rel->delete();
        }else{
            $rel->is_del = 1;
            $rel->save();
        }
        return enjson();
    }
}