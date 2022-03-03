<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @api 用户管理
 */
namespace app\workstar\api\v1;
use app\common\Api;
use app\workstar\model\WorkstarGuest;
use app\workstar\model\WorkstarEngineer;

class Guest extends Api{

    //登录的用户才允许访问
    protected $middleware = ['apiAuth'];
    
    /**
     * 列表
     */
    public function index(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'你不是工程师'); 
        }
        $param['page']    = $this->request->param('page/d',1);
        $param['keyword'] = $this->request->param('keyword');
        app('api')->apiSign($param);
        $rel  = WorkstarGuest::with(['user' => function($query){
                $query->field('id,phone_uid,face,nickname');
            }])->app()->withSearch(['title'],['title' => $param['keyword']])->hidden(['member_miniapp_id','uid'])->append(['typestext'])->page($this->page,10)->order('id desc')->select();
        return enjson($rel ? 200 : 204,$rel);
    }

    /**
     * 详情
     */
    public function find(int $id){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'你不是工程师'); 
        }
        app('api')->apiSign(['id' => $id]);
        $rel = WorkstarGuest::app()->with(['user' => function($query){
                $query->field('id,phone_uid,face,nickname');
            }])->where(['id' => $id])->find();
        return enjson(empty($rel) ? 204 : 200,$rel);
    }
    
    /**
     * 添加客户
     */
    public function edit(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'你不是工程师'); 
        }
        $data = [
            'id'        => $this->request->param('id/d'),
            'uid'       => $this->request->param('uid/d'),
            'types'     => $this->request->param('types/d',0),
            'sign_date' => $this->request->param('sign_date/s'),
            'title'     => $this->request->param('title/s'),
            'liaison'   => $this->request->param('liaison/s'),
            'address'   => $this->request->param('address/s'),
            'telphone'  => $this->request->param('telphone/s'),
            'level'     => $this->request->param('level/s'),
            'sign_work' => $this->request->param('sign_work/s'),
            'latitude'  => $this->request->param('latitude/s'),
            'longitude' => $this->request->param('longitude/s'),
            'notes'     => $this->request->param('notes/s'),
        ];
        $this->validate($data,'Guest.edit');
        app('api')->apiSign($data);
        if($data['uid'] > 0 && empty($data['id'])){
            $info = WorkstarGuest::app()->where(['uid' => $data['uid']])->find();
            if($info){
                return enjson(403,'请勿重复添加');
            }
        }
        $data['sign_date']         = strtotime($data['sign_date']);
        $data['member_miniapp_id'] = $this->request->weapp->id;
        if(empty($data['id'])){
            $data['number'] = date('Ymd-Hi').'-'.getcode(6);
            $result = WorkstarGuest::create($data);
        }else{
            $result = WorkstarGuest::app()->where(['id' => $data['id']])->update($data);
        }
        return enjson($result?200:403);
    }

    //删除
    public function delete(int $id){
        if(!WorkstarEngineer::isAuth($this->request->user->id,2)){
            return enjson(403,'审单员才有删除权限'); 
        }
        return enjson(WorkstarGuest::destroy($id)?200:0);
    }
}