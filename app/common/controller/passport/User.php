<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 会员管理
 */
namespace app\common\controller\passport;
use app\common\model\SystemUser;
use app\common\model\SystemUserLevel;

class User extends Common
{


   /**
     * 会员列表
     */
    public function index()
    {
        $keyword = $this->request->param('keyword/s');
        $types   = $this->request->param('types/d',0);
        $view['list'] = SystemUser::app($this->request->weapp->id)->withSearch(['title'], ['title' => $keyword])->where(['is_lock' => $types,'is_delete' =>0])->order('id desc')->paginate($this->pages);
        $view['types']   = $types;
        $view['keyword'] = $keyword;
        return view()->assign($view);
    }

    /**
     * 编辑用户
     * @access public
     */
    public function edit(){
        if(IS_AJAX){
            $param = [
                'id'           => $this->request->param('id/d'),
                'password'     => $this->request->param('password/s'),
                'safepassword' => $this->request->param('safepassword/s'),
            ];
            $updata = [];
            if ($param['safepassword']) {
                $this->validate($param, 'User.safepassword');
                $updata['safe_password'] = password_hash(md5($param['safepassword']),PASSWORD_DEFAULT);
            }
            if($param['password']){
                $updata['password'] = password_hash(md5($param['password']),PASSWORD_DEFAULT);
            }
            $result  = SystemUser::app($this->request->weapp->id)->where(['id' => $param['id']])->update($updata);
            return enjson($result?200:0);
        }else{
            $id = $this->request->param('id/d');
            $view['info'] = SystemUser::app($this->request->weapp->id)->where(['id' => $id])->find();
            return view()->assign($view);
        }
    }

    /**
     * 锁定
     * @param integer $id 用户ID
     */
    public function islock(int $id){
        if(IS_AJAX){
            $result = SystemUser::lock($this->request->weapp->id,$id);
            return enjson($result?200:0);
        } 
    }

    /**
     * 作废
     * @param integer $id 用户ID
     */
    public function delete(int $id){
        if(IS_AJAX){
            $result = SystemUser::isDelete($this->request->weapp->id,$id);
            return enjson($result?200:0);
        } 
    }

    /**
     * 溯源
     */
    public function level(int $id){
        $view['user'] = SystemUser::field('id,nickname,face,phone_uid,invite_code,create_time')->where(['id' => $id])->find();
        if(empty($view['user'] )){
            about(404,'未找到用户');
        }
        $view['level'] = SystemUserLevel::children_user($id);
        return view()->assign($view);
    }

    /**
     * 伞下
     * @param integer $uid
     * @return void
     */
    public function pyramid(int $id){
        $view['uid']        = $id;
        $view['people_num'] = SystemUserLevel::where(['parent_id' => $id])->count();
        return view()->assign($view);
    }
    /**
     * 伞下
     * @param integer $uid
     * @return void
     */
    public function ztree(int $uid){
        if (IS_AJAX) {
            $id = $this->request->param('id/d',0);
            $info = SystemUserLevel::pyramid($id ? $id : $uid);
            if(empty($info)){
                $info = [['id' => $uid,'name'=>'无用户']];
            }
            return json($info);
        }
    }

     /**
     * 重新梳理用户关系
     */
    public function reset(){
        if (IS_AJAX) {
            $code = $this->request->param('code');
            if (empty($code)) {
                return enjson(403, '邀请码不能空');
            }
            $is_invite = SystemUser::isInvite($code);
            if ($is_invite) {
                $uid = $this->request->param('uid/d', 0);
                if ($uid > 0) {
                    $user = SystemUser::app()->where(['id' => $uid])->find();
                    if (!$user) {
                        return enjson(403,'未找到用户');
                    }
                    $reset = $this->request->param('reset/d', 0);
                    if($reset == 1) {
                        SystemUserLevel::where(['uid' =>  $uid])->delete();
                    }
                    $info = SystemUserLevel::where(['uid' =>  $uid])->count();
                    if ($info > 0) {
                        return enjson(403,'已有关系禁止修改');
                    }
                    SystemUserLevel::addLevel($uid, $is_invite);
                    return enjson(200,'已重排了关系');
                } else {
                    return enjson(200,$is_invite);
                }
            }
        }else{
            return view();
        }
    }
}
