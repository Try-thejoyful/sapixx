<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 工单中心
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarGuest;
use app\workstar\model\WorkstarTask;
use app\workstar\model\WorkstarSale;

class Guest extends Common{

    /**
     * 列表
     */
    public function index(int $types = 0){
        $condition = [];
        switch ($types) {
            case 1:  //个人
                $condition[] = ['types','=','1'];
                $condition[] = ['is_del','=','0'];
                break;
            case 2:  //单位
                $condition[] = ['types','=','2'];
                $condition[] = ['is_del','=','0'];
                break;
            case 3:  //企业
                $condition[] = ['types','=','3'];
                $condition[] = ['is_del','=','0'];
                break;
            case 4:   //回收站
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

    /**
     * 添加订单
     */
    public function edit(int $id = 0){
        if(IS_POST){
            $data = [
                'member_miniapp_id' => $this->request->weapp->id,
                'uid'               => $this->request->param('uid/d',0),
                'sign_date'         => $this->request->param('sign_date/s'),
                'types'             => $this->request->param('types/d',0),
                'title'             => $this->request->param('title/s'),
                'liaison'           => $this->request->param('liaison/s'),
                'address'           => $this->request->param('address/s'),
                'telphone'          => $this->request->param('telphone/s'),
                'level'             => $this->request->param('level/s'),
                'sign_work'         => $this->request->param('sign_work/s'),
                'notes'             => $this->request->param('notes/s'),
                'longitude'         => $this->request->param('longitude/s'),
                'latitude'          => $this->request->param('latitude/s')
            ];
            $this->validate($data,'Guest.edit');
            $data['sign_date'] = strtotime($data['sign_date']);
            if($data['uid'] <= 0){
                return enjson(403,'请选择绑定的微信');
            }
            if($id){
                //判断是否修改了绑定微信工单
                $info = WorkstarGuest::apps()->where(['id' => $id])->find();
                if(empty($info)){
                    return enjson(403,'未找到当前客户');
                }
                //判断换了UID
                $allupdate = false;
                if($info->uid > 0 && $info->uid =! $data['uid']){
                    $user = WorkstarGuest::apps()->where(['uid' => $data['uid']])->find();
                    if($user){
                        return enjson(403,'当前微信用户已绑定其它客户');
                    }
                    $allupdate = true;
                }else{
                    $user = WorkstarGuest::apps()->where([['uid','=',$data['uid']],['id','<>',$id]])->find();
                    if ($user) {
                        return enjson(403, '请勿重复绑定,每个微信仅可以绑定一个客户');
                    }
                }
                $result = WorkstarGuest::apps()->where(['id' => $id])->update($data);
                //批量修改
                if($resul){
                    
                }
            }else{
                $info = WorkstarGuest::apps()->where(['uid' => $data['uid']])->find();
                if($info){
                    return enjson(403,'请勿重复绑定,每个微信仅可以绑定一个客户');
                }
                $result = WorkstarGuest::create($data);
            }
            return enjson($result?200:0);
        }else{
            $view['info'] = WorkstarGuest::apps()->where(['id' => $this->request->param('id/d')])->find();
            return view()->assign($view);
        }
    }

    //删除
    public function delete(int $id){
        $task = WorkstarTask::where(['guest_id' => $id])->find();
        $sale = WorkstarSale::where(['guest_id' => $id])->find();
        if(empty($task) && empty($sale)){
            $result = WorkstarGuest::apps()->where(['id' => $id])->delete();
        }else{
            $result = WorkstarGuest::apps()->where(['id' => $id])->update(['is_del' => 1]);
        }
        return enjson($result?200:0);

    }
}