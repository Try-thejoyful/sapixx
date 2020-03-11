<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 用户管理
 */
namespace app\system\controller\admin;
use app\common\model\Member as AppMember;
use app\common\model\MemberMiniapp;
use app\common\controller\Admin;
use app\common\event\Passport;
use app\system\model\MemberBank;
use app\system\model\MemberBankBill;
use think\facade\Request;

class Member extends Admin{

    public function initialize(){
        parent::initialize();
        $this->assign('pathMaps', [['name'=>'用户管理','url'=>url("system/admin.member/index")]]);
    }

    /**
     * 会员列表
     */
    public function index($types = 0){ 
        $keyword = $this->request->param('keyword');
        $condition['is_lock']   = $types ? 1 : 0;
        $condition['parent_id'] = 0;
        if(!empty($keyword)){
            $condition['phone_id'] = $keyword;     
        }
        $view['keyword']     = $this->request->param('keyword');
        $view['list']        = AppMember::where($condition)->order('id desc')->paginate(20,false,['query'=>['types'=>$types]]);
        $view['money']       = MemberBank::sum('money');
        $view['lack_money']  = MemberBank::sum('lack_money');
        $view['consume']     = MemberBankBill::where(['state' => 1])->sum('money');
        $view['types'] = $types;
        return view()->assign($view);   
    }

    /**
     * 用户列表
     */
    public function select(){
        $keyword = $this->request->param('keyword');
        $condition['is_lock'] = 0;
        if(!empty($keyword)){
            $condition['phone_id'] = $keyword;     
        }
        $view['keyword'] = $this->request->param('keyword');
        $view['input']   = $this->request->param('input');
        $view['list']    = AppMember::where($condition)->order('id desc')->paginate(20);
        return view()->assign($view);   
    }    

    /**
     * 会员列表
     */
    public function add(){
        if(request()->isAjax()){
            $data = [
                'username'         => $this->request->param('username/s'),
                'password'         => $this->request->param('password/s'),
                'password_confirm' => $this->request->param('repassword/s'),
                'phone_id'         => $this->request->param('phone/d'),
                'lock_config'      => 0,
            ];
            $validate = $this->validate($data,'Member.add');
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $result  = AppMember::edit($data);
            if(!$result){
                return json(['code'=>0,'msg'=>'操作失败']);
            }else{
                return json(['code'=>200,'msg'=>'操作成功','url'=>url('system/admin.member/index')]);
            }
        }else{
            return view();   
        }
    }

    /**
     * 编辑用户
     */
    public function edit(){
        if(request()->isAjax()){
            $data = [
                'id'               => $this->request->param('id/d'),
                'username'         => $this->request->param('username/s'),
                'password'         => $this->request->param('password/s'),
                'password_confirm' => $this->request->param('repassword/s'),
                'phone_id'         => $this->request->param('phone/d'),
                'lock_config'      => $this->request->param('lock_config/d',0),
            ];
            $validate = $this->validate($data,'Member.edit');
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $result  = AppMember::edit($data);
            if(!$result){
                return json(['code'=>0,'msg'=>'操作失败']);
            }else{
                return json(['code'=>200,'msg'=>'操作成功','url'=>url('system/admin.member/index')]);
            }
        }else{
            $id   = $this->request->param('id/d');
            $info = AppMember::where(['id'=>$id])->find();
            if(!$info){
                return $this->error("404 NOT FOUND");
            }
            $view['info']  = $info;
            return view()->assign($view);
        }
    }

    /**
     * 检测手机号是否重复
     */
    public function isphone(){
        $userid = $this->request->param('id/d');
        $value  = $this->request->param('param/s');
        if($userid){
            $result = AppMember::where('id','<>',$userid)->where(['phone_id' => $value])->find();
        }else{
            $result = AppMember::where(['phone_id' => $value])->find();
        }
        if($result){
            return json(['status'=>'n','info'=>'手机号已存在']);
        }else{
            return json(['status'=>'y','info'=>'可以使用']);
        }
    } 
    
    /**
     * 锁定
     * @param integer $id 用户ID
     */
    public function islock(int $id){
        $result = AppMember::lock($id);
        if(!$result){
            return json(['code'=>0,'message'=>'操作失败']);
        }else{
            return json(['code'=>200,'message'=>'操作成功']);
        }
    }

    /**
     * 管理中心
     * @param integer $id 用户ID
     */
    function manage(){
        $id = Request::param('id/d',0);
        if($id){
            $condition['id'] = $id;
        }
        $uid = Request::param('uid/d',0);
        if($uid){
            $condition['member_id'] = $uid;
        }
        if(empty($condition)){
            return $this->error("参数不能为空");
        }
        Passport::clearMiniapp();
        Passport::setlogout();
        $rel = MemberMiniapp::where($condition)->find();
        if(empty($rel)){
            return $this->error("当前用户未开通任何应用");
        }else{
            if($rel['is_lock'] == 1){
                return $this->error("应用已被锁定,禁止管理");
            }
            $member = AppMember::where(['id' => $rel->member_id])->find();
            if($member['is_lock'] == 1){
                return $this->error("帐号已被锁定,禁止管理");
            }
            $param = [
                'member_id'         => $rel['member_id'],
                'miniapp_id'        => $rel['miniapp_id'],
                'member_miniapp_id' => $rel['id'],
            ];
            Passport::setMiniapp($param);
            Passport::setLogin($member);
            $this->redirect(url('system/passport.index/index'),302);
        }        
    }

    /**
     * 用户账单
     * @return void
     */
    public function bill(){
        $uid = Request::param('uid/d',0);
        $view['bank'] = MemberBank::where(['member_id' =>$uid])->find();
        $view['consume'] = MemberBankBill::where(['member_id' => $uid,'state' => 1])->sum('money');
        $view['list'] = MemberBankBill::where(['member_id' => $uid])->order('update_time desc')->paginate(20,false,['query'=>['uid' => $uid]]);
        $view['pathMaps'] = [['name'=>'用户管理','url'=>'javascript:;'],['name'=>'财务管理','url'=>'javascript:;']];
        return view()->assign($view);
    }
}
