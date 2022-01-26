<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 用户管理
 */
namespace app\common\controller\admin;
use app\common\model\SystemMember;
use app\common\model\SystemMemberMiniapp;
use app\common\model\SystemMemberBill;
use app\common\model\SystemAgent;

class Member extends Common{

    /**
     * 会员列表
     */
    public function index($types = 0,$keyword = null){ 
        switch ($types) {
            case 1:
                $condition[] = ['is_lock','=',1];
                break;
            case 2:
                $condition[] = ['agent_id','>',0];
                break;
            default:
                $condition[] = ['is_lock','=',0];
                break;
        }
        $condition[] = ['parent_id','=',0];
        if(!empty($keyword)){
            $condition[] = ['phone_id','=',$keyword];
        }
        $view['list']        = SystemMember::where($condition)->order('id desc')->paginate($this->pages);
        $view['money']       = SystemMember::sum('money');
        $view['lock_money']  = SystemMember::sum('lock_money');
        $view['consume']     = SystemMemberBill::where('money','<',0)->sum('money');
        return view()->assign($view);   
    }

    /**
     * 编辑用户
     */
    public function edit(){
        if(IS_AJAX){
            $data = [
                'id'                  => $this->request->param('id/d',0),
                'agent_id'            => $this->request->param('agent_id/d',0),
                'username'            => $this->request->param('username/s'),
                'phone_id'            => $this->request->param('phone/d'),
                'login_password'      => $this->request->param('password/s','sapixx'),
                'login_safe_password' => $this->request->param('safe_password/s','sapixx')
            ];
            $this->validate($data,$data['id']?'Member.edit':'Member.add');
            $data['password']      = $data['login_password'];
            $data['safe_password'] = $data['login_safe_password'];
            //判断手机号是否重复
            $condition = [];
            if($data['id']){
                $condition[] = ['id','<>',$data['id']];
            }
            $info = SystemMember::where($condition)->where(['phone_id' => $data['phone_id']])->find();
            if(!empty($info)){
                return enjson(0,'手机账号已存在');
            }
            return enjson(SystemMember::edit($data) ? 200 : 0);
        }else{
            $view['info']  = SystemMember::where(['id'=>$this->request->param('id/d',0)])->find();
            $view['agent'] = SystemAgent::order('id desc')->select();
            return view()->assign($view);
        }
    }

    /**
     * 帐号充值
     * @return void
     */
    public function recharge(){
        if(IS_AJAX){
            $data = [
                'id'         => $this->request->param('id/d',0),
                'money'      => $this->request->param('money/d',0),
                'lock_money' => $this->request->param('lock_money/d',0),
                'free_app'   => $this->request->param('free_app/d',0)
            ];
            $info = SystemMember::where(['id' => $data['id']])->find();
            if(empty($info)){
                return enjson(0);
            }
            $info->money      = ['inc',$data['money']];
            $info->lock_money = ['inc',$data['lock_money']];
            $info->free_app   = ['inc',$data['free_app']];
            $result = $info->save();
            if($data['money'] > 0){
                SystemMemberBill::create(['money' => $data['money'],'member_id'=>$info->id,'message' =>'平台赠送金额']);
            }
            if($data['lock_money'] > 0){
                SystemMemberBill::create(['money' => $data['lock_money'],'member_id'=>$info->id,'message' =>'平台充值锁定金额']);
            }
            return enjson(200);
        }else{
            $view['info']  = SystemMember::where(['id'=>$this->request->param('id/d',0)])->find();
            return view()->assign($view);
        }
    }

    /**
     * 检测手机号是否重复
     */
    public function isphone(){
        $member_id = $this->request->param('id/d');
        $phone     = $this->request->param('phone');
        if($member_id){
            $result = SystemMember::where('id','<>',$member_id)->where(['phone_id' => $phone])->find();
        }else{
            $result = SystemMember::where(['phone_id' => $phone])->find();
        }
        if($result){
            return json(['error'=>'手机号重复']);
        }else{
            return json(['ok'=>'手机号可用']);
        }
    } 
    
    /**
     * 锁定
     * @param integer $id 用户ID
     */
    public function islock(int $id){
        $result = SystemMember::lock($id);
        return enjson($result ? 200 : 0);
    }

    /**
     * 锁定
     * @param integer $id 用户ID
     */
    public function lockConfig(int $id){
        $result = SystemMember::lockConfig($id);
        return enjson($result ? 200 : 0);
    }

    /**
     * 管理中心
     * @param integer $id 用户ID
     */
    public function manage(int $uid = 0,int $id = 0){
        if($uid){
            $condition['member_id'] = $uid;
        }
        if($id){
            $condition['id']        = $id;
        }
        if(empty($condition)){
            return exitjson(403,'未找到你要管理的应用');
        }
        $this->app->manage->clearLogin();
        $condition['is_lock'] = 0; 
        if($id){
            $rel = SystemMemberMiniapp::where($condition)->find();
            if(empty($rel)){
                return exitjson(403,'当前用户未开通任何应用');
            }
            $this->app->manage->setWeapp($rel);
            $uid = $rel->member_id;
        }
        $member = SystemMember::where(['id' => $uid])->find();
        if(empty($member)){
            return exitjson(403,'未找到用户');
        }
        $this->app->manage->setLogin($member);
        return redirect((string)url('system/passport.index/index'),302);
    }

    /**
     * 用户账单
     * @return void
     */
    public function bill(int $uid = 0){
        $view['bank']    = SystemMember::where(['id' => $uid])->field('money,lock_money,free_app')->find();
        $view['consume'] = SystemMemberBill::where([['money','<',0],['member_id','=',$uid]])->sum('money');
        $view['list']    = SystemMemberBill::where(['member_id' => $uid])->order('update_time desc')->paginate($this->pages);
        return view()->assign($view);
    }
}
