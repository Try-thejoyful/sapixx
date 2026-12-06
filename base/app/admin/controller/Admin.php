<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 管理员
 */
declare(strict_types=1);


namespace base\app\admin\controller;

use base\model\SystemAdmin;

class Admin extends Common
{
    /**
     * 列表
     * @access public
     */
    public function index()
    {
        $view['list']  = SystemAdmin::order('id desc')->select();
        $view['breadcrumb'] = [['name' =>'Dashboard','icon' =>'window'],['name' =>'Account management','url' => (string)url('admin/index')]];
        return view()->assign($view);
    }

    /**
     * 编辑用户
     * @access public
     */
    public function edit()
    {
        if(IS_AJAX && IS_POST) {
            $data = [
                'id'               => $this->request->param('id/d', 0),
                'username'         => $this->request->param('username/s'),
                'password'         => $this->request->param('password/s'),
                'password_confirm' => $this->request->param('repassword/s'),
                'about'            => $this->request->param('about/s'),
                'ip'               => $this->request->ip(),
            ];
            $this->validate($data, 'Admin.edit');
            $result  = SystemAdmin::updateUser($data);
            if($result) {
                return enjson(200, ['url' => (string)url('admin/index')]);
            }
            return enjson(0);
        } else {
            $view['info']       = SystemAdmin::where(['id' => $this->request->param('id/d', 0)])->find();
            if (empty($view['info'])) {
                $this->error('Administrator does not exist or was deleted');
            }
            $view['breadcrumb'] = [['name' =>'Dashboard','icon' =>'window'],['name' =>'Account management','url' => (string)url('admin/index')],['name' =>'Create / edit']];
            return view()->assign($view);
        }
    }


    /**
     * [删除]
     * @access public
     * @return bool
     */
    public function delete()
    {
        $id = $this->paramInt('id');
        if($id == 1) {
            return enjson(403);
        }
        if (! SystemAdmin::where(['id' => $id])->find()) {
            return enjson(404, 'Administrator does not exist or was deleted');
        }
        SystemAdmin::destroy($id);
        return enjson(204);
    }

    /**
     * 检测手机号是否重复
     */
    public function isPass()
    {
        $id       = $this->request->param('id/d');
        $username = $this->request->param('username/s');
        if($id) {
            $result = SystemAdmin::where('id', '<>', $id)->where(['username' => $username])->find();
        } else {
            $result = SystemAdmin::where(['username' => $username])->find();
        }
        if($result) {
            return json(['error'=>'Username already exists']);
        } else {
            return json(['ok'=>'Available']);
        }
    }
}
