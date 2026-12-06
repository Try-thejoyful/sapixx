<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * Member management
 */
declare (strict_types = 1);

namespace base\app\tenant\controller;
use base\model\SystemUser;
use base\model\SystemUserRelation;
use base\model\SystemUserRuid;

class User extends Common {

    protected $middlewares = ['base\app\tenant\middleware\Manage'];

    /**
     * 会员列表
     */
    public function index() {
        $keyword = $this->request->param('keyword/s');
        $types   = $this->request->param('types/d', 0);
        switch ($types) {
        case 1:
            $condition['is_lock']   = 1;
            $condition['is_delete'] = 0;
            break;
        case 2:
            $condition['is_delete'] = 1;
            break;
        default:
            $condition['is_lock']   = 0;
            $condition['is_delete'] = 0;
            break;
        }
        $view['list']    = SystemUser::withSearch(['keyword'], ['keyword' => $keyword])->where($condition)->apps()->order('id desc')->paginate($this->pages);
        $view['types']   = $types;
        $view['keyword'] = $keyword;
        return view()->assign($view);
    }

    /**
     * 弹窗选择用户
     */
    public function selectWin() {
        if (IS_POST) {
            $ids = $this->request->param('ids/s');
            if (empty($ids)) {
                return enjson(403, 'No user selected');
            } else {
                return enjson(204, ['uid' => $ids]);
            }
        } else {
            $keyword         = $this->request->param('keyword/s');
            $page            = $this->request->param('page/d', 1);
            $view['list']    = SystemUser::apps()->withSearch(['keyword'], ['keyword' => $keyword])->where(['is_delete' => 0, 'is_lock' => 0])->append(['as_face', 'as_nickname', 'as_phone'])->page($page, 6)->select();
            $view['keyword'] = $keyword;
            return view()->assign($view);
        }
    }

    /**
     * 编辑用户
     * @access public
     */
    public function edit() {
        //缺少App上下文时给出可读Notice,避免apps()作用域与模板取空属性
        if (empty($this->request->apps)) {
            $this->error('Please enter from the application management portal');
        }
        if (IS_AJAX && IS_POST) {
            $param = [
                'id'           => $this->request->param('id/d'),
                'phone'        => $this->request->param('phone/s'),
                'password'     => $this->request->param('password/s'),
                'safepassword' => $this->request->param('safepassword/s'),
            ];
            $updata['phone'] = $param['phone'];
            //安全支付密码
            if ($param['safepassword']) {
                $this->validate($param, 'User.safepassword');
                $updata['safe_password'] = password_hash(md5($param['safepassword']), PASSWORD_DEFAULT);
            }
            //登录密码
            if ($param['password']) {
                $this->validate($param, 'User.password');
                $updata['password'] = password_hash(md5($param['password']), PASSWORD_DEFAULT);
            }
            $this->validate($param, 'User.edit');
            $user = SystemUser::where(['id' => $param['id']])->apps()->find();
            if (empty($user)) {
                return enjson(403, 'User not found');
            }
            SystemUser::where(['id' => $param['id']])->apps()->update($updata);
            return enjson(200);
        } else {
            $id           = $this->request->param('id/d');
            $view['info'] = SystemUser::where(['id' => $id])->apps()->append(['as_face', 'as_nickname', 'as_phone'])->find();
            if (empty($view['info'])) {
                $this->error('User not found');
            }
            return view()->assign($view);
        }
    }

    /**
     * Locked
     * @param integer $id 用户ID
     */
    public function islock()
    {
        $result = SystemUser::where(['id' => $this->paramInt('id')])->apps()->find();
        if (! $result) {
            return enjson(404, 'User does not exist or was deleted');
        }
        if ($result->is_delete == 1) {
            return enjson(403, 'User is canceled and cannot be locked');
        }
        $result->is_lock = $result->is_lock ? 0 : 1;
        $result->save();
        //调用状态改变Event
        try {
            eventer('UserLockAfter', $this->request->app->appname, $result);
        } catch (\Exception $e) {
        }
        return enjson(200);
    }

    /**
     * 作废
     * @param integer $id 用户ID
     */
    public function delete()
    {
        $id     = $this->paramInt('id');
        $result = SystemUser::where(['id' => $id])->apps()->find();
        if (! $result) {
            return enjson(404, 'User does not exist or was deleted');
        }
        //删除主用户
        $result->is_delete = 1;
        $result->is_lock   = 1;
        $result->phone     = '';
        $result->save();
        //批量删除终端用户
        SystemUserRuid::where(['uid' => $id])->update(['is_delete' => 1]);
        //调用删除Event
        try {
            eventer('UserDeleteAfter', $this->request->app->appname, $result);
        } catch (\Exception $e) {
        }
        return enjson(200);
    }

    /**
     * 溯源
     */
    public function source()
    {
        $id = $this->paramInt('id');
        $view['info'] = SystemUser::where(['id' => $id])->apps()->append(['as_face', 'as_nickname', 'as_phone'])->findOrEmpty();
        if ($view['info']->isEmpty()) {
            $this->error('User not found');
        }
        $view['level'] = SystemUserRelation::source($id);
        return view()->assign($view);
    }

    /**
     * 伞下
     * @param integer $uid
     */
    public function pyramid() {
        $id = $this->request->param('id');
        if (IS_POST) {
            $id   = $id ?: $this->request->param('rootid', 0);
            $info = SystemUserRelation::pyramid($id);
            return json($info);
        } else {
            $view['info'] = SystemUser::where(['id' => $id])->apps()->find();
            if (! $view['info']) {
                $this->error('User not found');
            }
            $view['people_num'] = SystemUserRelation::where(['parent_id' => $id])->count();
            return view()->assign($view);
        }
    }

    /**
     * 来源
     * @param integer $uid
     */
    public function client()
    {
        //缺少App上下文(未从Tenant apps入口进入)时给出可读Notice,避免apps()作用域取空属性
        if (empty($this->request->apps)) {
            $this->error('Please enter from the application management portal');
        }
        $id = $this->paramInt('id');
        $view['info'] = SystemUser::where(['id' => $id])->apps()->find();
        if (! $view['info']) {
            $this->error('User not found');
        }
        $view['lists'] = SystemUserRuid::uid($id)->apps()->select();
        return view()->assign($view);
    }

    /**
     * 重新梳理用户关系
     */
    public function reset() {
        if (IS_POST) {
            $uid    = $this->request->param('uid/d');
            $invite = $this->request->param('invite/d');
            if (empty($invite) || empty($uid)) {
                return enjson(403, 'No user selected to move');
            }
            if ($uid == $invite) {
                return enjson(403, 'This relationship cannot be changed');
            }
            //不能移动到自己的下级(会造成关系链成环,进而出现"自己给自己发佣金")
            if (SystemUserRelation::where(['uid' => $invite, 'parent_id' => $uid])->count() > 0) {
                return enjson(403, 'Cannot move under your own subordinate; choose another parent');
            }
            $rel = SystemUser::where(['id' => $uid])->apps()->find();
            if (! $rel) {
                return enjson(403, 'Target user not found');
            }
            $result = SystemUserRelation::where(['uid' => $uid, 'layer' => 1])->find();
            if ($result && $invite == $result->parent_id) {
                return enjson(403, 'Relationship is unchanged');
            }
            //重置全部伞下关系
            SystemUserRelation::where(['uid' => $uid])->delete();
            $sub_uid = [];
            if (SystemUserRelation::addLayer($uid, $invite)) {
                $sub_layer = SystemUserRelation::where(['parent_id' => $uid])->field('uid')->order('layer asc')->select();
                if (! $sub_layer->isEmpty()) {
                    //读取原一级关系保存到变量
                    $sub_uid = array_column($sub_layer->toArray(), 'uid');
                    $layer   = SystemUserRelation::where(['uid' => $sub_uid, 'layer' => 1])->order('layer asc')->select();
                    //删除所有子节点的关系
                    SystemUserRelation::where(['uid' => $sub_uid])->delete();
                    foreach ($layer as $value) {
                        SystemUserRelation::addLayer($value->uid, $value->parent_id);
                    }
                }
                //移动完成后清理历史遗留的脏数据,并重建连续层级
                SystemUserRelation::clearDirty(array_merge([$uid], $sub_uid));
                return enjson(200);
            }
            return enjson(403, 'Relationship rebuild failed');
        } else {
            $id           = $this->request->param('id/d');
            $view['info'] = SystemUser::where(['id' => $id])->apps()->find();
            if (! $view['info']) {
                $this->error('User not found');
            }
            return view()->assign($view);
        }
    }
}
