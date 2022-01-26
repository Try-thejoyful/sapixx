<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 管理员
 */
namespace app\common\controller\admin;
use app\common\controller\Admin;
use app\common\model\SystemAdmin;

class User extends Common{

    /**
     * 列表
     * @access public
     */
    public function index(){
        $view['list']  = SystemAdmin::order('id desc')->paginate($this->pages);
        return view()->assign($view);
    }

    /**
     * 编辑用户
     * @access public
     */
    public function edit(){
        if(IS_AJAX){
            $data = [
                'id'               => $this->request->param('id/d',0),
                'username'         => $this->request->param('username/s'),
                'password'         => $this->request->param('password/s'),
                'password_confirm' => $this->request->param('repassword/s'),
                'about'            => $this->request->param('about/s'),
                'ip'               => $this->request->ip(),
            ];
            $this->validate($data,'Admin.edit');
            $result  = SystemAdmin::updateUser($data);
            if(!$result){
                return enjson(0);
            }else{
                return enjson(200,['url'=>(string)url('system/admin.user/index')]);
            }
        }else{
            $view['info'] = SystemAdmin::where(['id' => $this->request->param('id/d',0)])->find();;
            return view()->assign($view);
        }
    }

    /**
     * [删除]
     * @access public
     * @return bool
     */
    public function delete(int $id){
        return enjson(SystemAdmin::destroy($id)?200:0);
    }

    /**
     * 检测手机号是否重复
     */
    public function isPass(){
        $id       = $this->request->param('id/d');
        $username = $this->request->param('username/s');
        if($id){
            $result = SystemAdmin::where('id','<>',$id)->where(['username' => $username])->find();
        }else{
            $result = SystemAdmin::where(['username' => $username])->find();
        }
        if($result){
            return json(['error'=>'相同用户名已存在']);
        }else{
            return json(['ok'=>'可以使用']);
        }
    } 
}