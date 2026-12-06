<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 访问控制
 */
declare(strict_types=1);


namespace base\app\tenant\controller;

use base\model\SystemTenantGroup;
use base\model\SystemTenant;
use base\model\SystemTenantApps;
use base\model\SystemApps;
use base\model\SystemTenantBill;
use think\exception\ValidateException;
use util\Ary;

class Acl extends Common
{
    protected $middlewares = ['base\app\tenant\middleware\Manage'];

    //设置控制器请求方式
    protected $method      = ['getsms' => 'post'];

    /**
     * Account management
     */
    public function index()
    {
        //缺少App上下文(未从Tenant apps入口进入)时给出可读Notice,避免在false上取属性
        if (empty($this->request->apps)) {
            $this->error('Please enter from the application management portal');
        }
        $list = SystemTenantApps::where(['apps_id' => $this->request->apps->id])->order('id desc')->paginate($this->pages);
        $view['list'] = $list;
        return view()->assign($view);
    }

    /**
     * 编辑用户
     * @param integer $tenant_id
     */
    public function edit()
    {
        //缺少App上下文时给出可读Notice(提交入口同样需要,避免在false上取属性)
        if (empty($this->request->apps)) {
            $this->error('Please enter from the application management portal');
        }
        $id = $this->request->param('id/d', 0);
        if(IS_POST) {
            $data = [
                'id'             => $id,
                'group_id'       => $this->request->post('group_id/d', 0),
                'username'       => $this->request->post('username/s'),
                'phone_id'       => $this->request->post('phone/d'),
                'edit_password'  => $this->request->post('password/s'),
            ];
            $this->validate($data, 'Account.subset');
            if($id) {
                $result = SystemTenant::where(['parent_id' =>  $this->request->tenant->id,'id' => $id])->find();
                if(empty($result)) {
                    return enjson(403, 'You cannot modify another account's info');
                }
                $condition[] = ['id','<>',$id];
            }
            $condition[] = ['phone_id','=',$data['phone_id']];
            if(SystemTenant::where($condition)->count()) {
                return enjson(403, 'Bound phone account ID already exists');
            }
            $data['parent_id'] = $this->request->tenant->id;
            $data['password']  = $data['edit_password'];
            $rel = SystemTenant::edit($data);
            if($id) {
                SystemTenantApps::where(['apps_id' => $this->request->apps->id,'tenant_id' => $rel->id])->update(['group_id' => $data['group_id']]);
            } else {
                SystemTenantApps::create(['apps_id' => $this->request->apps->id,'tenant_id' => $rel->id,'group_id' => $data['group_id']]);
            }
            return enjson(200, ['url' =>(string)url('acl/index')]);
        } else {
            if($id) {
                $result = SystemTenant::where(['parent_id' =>  $this->request->tenant->id,'id' => $id])->find();
                if(empty($result)) {
                    abort(403, 'Not your sub-account; you cannot modify it');
                }
            }
            $view['info']  = SystemTenantApps::where(['apps_id' => $this->request->apps->id,'tenant_id'=> $id])->find();
            $view['group'] = SystemTenantGroup::apps()->order('id desc')->select();
            $this->bread([['name'=>'About app'],['name'=>'Account management','url' => (string)url('acl/index')],['name'=>'Sub-account settings']]);
            return view()->assign($view);
        }
    }

    /**
     * 编辑用户
     */
    public function bind()
    {
        if(IS_POST) {
            $data = [
                'group_id' => $this->request->post('group_id/d', 0),
                'phone_id' => $this->request->post('phone_id/d'),
                'sms_code' => $this->request->post('sms_code/d'),
            ];
            $this->validate($data, 'Account.phone');
            if (!app('sms')->isCode($data['phone_id'], $data['sms_code'])) {
                return enjson(403, 'Invalid verification code');
            }
            $tenant = SystemTenant::where([['phone_id','=',$data['phone_id']],['id','<>',$this->request->tenant->id]])->find();
            if (!$tenant) {
                return enjson(403, 'Phone account not found');
            }
            $result = SystemTenantApps::where(['apps_id' => $this->request->apps->id,'tenant_id'=> $tenant->id])->find();
            if ($result) {
                return enjson(403, 'Binding the same account repeatedly is forbidden');
            }
            SystemTenantApps::create(['apps_id' => $this->request->apps->id,'tenant_id' => $tenant->id,'group_id' => $data['group_id']]);
            return enjson(200, ['url' =>(string)url('acl/index')]);
        } else {
            $view['group'] = SystemTenantGroup::apps()->order('id desc')->select();
            $this->bread([['name'=>'About app'],['name'=>'Account management','url' => (string)url('acl/index')],['name'=>'Bind administrator']]);
            return view()->assign($view);
        }
    }

    /**
     * 编辑Bind administrator
     */
    public function bindEdit()
    {
        $id = $this->request->param('id/d', 0);
        if(IS_POST) {
            $group_id = $this->request->post('group_id/d', 0);
            SystemTenantApps::where(['apps_id' => $this->request->apps->id,'tenant_id' => $id])->update(['group_id' => $group_id]);
            return enjson(200, ['url' =>(string)url('acl/index')]);
        } else {
            if($id) {
                $result = SystemTenant::where(['parent_id' =>  $this->request->tenant->id,'id' => $id])->find();
                if(!empty($result)) {
                    return redirect((string)url('acl/edit', ['id' => $id]));
                }
            }
            $view['info']  = SystemTenantApps::where(['apps_id' => $this->request->apps->id,'tenant_id'=> $id])->find();
            if(!$view['info']) {
                $this->error('Bound account not found');
            }
            $view['group'] = SystemTenantGroup::apps()->order('id desc')->select();
            $this->bread([['name'=>'About app'],['name'=>'Account management','url' => (string)url('acl/index')],['name'=>'Bind administrator']]);
            return view()->assign($view);
        }
    }

    /**
     * 删除子帐号
     * @access public
     * @return bool
     */
    public function delete()
    {
        $id = $this->request->param('id/d', 0);
        SystemTenantApps::where(['apps_id' => $this->request->apps->id,'id' => $id])->delete();
        $apps = SystemApps::where(['tenant_id' => $id])->count();
        $bill = SystemTenantBill::where(['tenant_id' => $id])->count();
        if(empty($apps) && empty($bill)) {
            SystemTenant::where(['parent_id' => $this->request->tenant->id,'id' => $id])->delete();
        }
        return enjson(204);
    }

    /**
     * Locked
     * @param integer $id 用户ID
     */
    public function islock()
    {
        $id = $this->request->param('id/d', 0);
        $result = SystemTenantApps::where(['apps_id' => $this->request->apps->id,'id' => $id])->find();
        if (empty($result)) {
            return enjson(404, 'Data does not exist or was deleted');
        }
        $result->is_lock = $result->is_lock ? 0 : 1;
        $result->save();
        return enjson(200);
    }

    /**
     * 检测手机号是否重复
     */
    public function isphone()
    {
        $tenant_id = $this->request->param('id/d');
        $phone     = $this->request->param('phone');
        try {
            validate(['phone_id' => 'require|mobile'])->check(['phone_id'  => $phone]);
        } catch (ValidateException $e) {
            return json(['error'=>'Invalid phone number']);
        }
        if($tenant_id) {
            $result = SystemTenant::where('id', '<>', $tenant_id)->where(['phone_id' => $phone])->find();
        } else {
            $result = SystemTenant::where(['phone_id' => $phone])->find();
        }
        if($result) {
            return json(['error'=>'Phone number already used']);
        } else {
            return json(['ok'=>'Phone number is available']);
        }
    }

    /**
     * 权限组
     */
    public function group()
    {
        $this->bread([['name'=>'About app'],['name'=>'Role management','url' => (string)url('acl/group')]]);
        $view['list'] = SystemTenantGroup::apps()->order('id desc')->paginate($this->pages);
        return view()->assign($view);
    }

    /**
     * 编辑权限
     */
    public function groupEdit()
    {
        $id = $this->request->param('id/d', 0);
        if(IS_POST) {
            $data = [
                'id'      => $id,
                'title'   => $this->request->param('title/s'),
                'remark'  => $this->request->param('remark/s'),
                'rank'    => $this->request->param('rank/d', 0),
                'menu'    => $this->request->param('menu/s'),
                'rules'   => $this->request->param('rules/s'),
                'apps_id' => $this->request->apps->id,
            ];
            $rank = app('configs')->tenant($this->request->app->appname, 'rank');
            if(empty($rank)) {
                $data['rank_text'] = 'Sub-admin';
            } else {
                $rank = array_combine(array_column($rank, 'rank'), array_column($rank, 'title'));
                $data['rank_text'] = $rank[$data['rank']]??'Sub-admin';
            }
            SystemTenantGroup::edit($data);
            return enjson(200, ['url' =>(string)url('acl/group')]);
        } else {
            $this->bread([['name'=>'About app'],['name'=>'Role management','url' => (string)url('acl/group')]]);
            $view['info']   = SystemTenantGroup::where(['id' => $id])->apps()->find();
            $view['rank']   = app('configs')->tenant($this->request->app->appname, 'rank');
            $view['rules']  = empty(app('configs')->tenant($this->request->app->appname, 'rules')) ? false : true;
            return view()->assign($view);
        }
    }

    /**
      * 删除角色
      * @access public
      * @return bool
      */
    public function groupDel()
    {
        $id = $this->request->param('id/d', 0);
        $tenant = SystemTenantApps::where(['group_id' => $id])->apps()->count();
        if($tenant) {
            return enjson(403, 'Role is in use; deletion is blocked.');
        }
        SystemTenantGroup::where(['id' => $id])->apps()->delete();
        return enjson(204);
    }

    /**
     * 读取权限表
     */
    public function rules()
    {
        //缺少App上下文时返回JSON错误,避免读取 $request->app->appname 崩溃
        if (empty($this->request->apps) || empty($this->request->app)) {
            return enjson(403, 'Please enter from the application management portal');
        }
        $id = $this->request->param('id/d', 0);
        $rules = [];
        if($id) {
            $info = SystemTenantGroup::where(['id' => $id])->apps()->find();
            $rules = $info ? array_flip($info->rules) : [];
        }
        $acl  = app('configs')->tenant($this->request->app->appname, 'rules');
        if(empty($acl)) {
            return enjson(204);
        }
        //设置规则的MD5值
        $acl = Ary::array_values_set($acl, function ($value, $key) {
            if($key == 'rule') {
                $value = array_map(fn ($var) => md5($var), explode('|', $value));
                return implode('|', $value);
            }
            return $value;
        });
        $acl = Ary::array_values_append($acl, 'checked', function ($value, $key) use ($rules) {
            if($key == 'rule') {
                $rule = explode('|', $value);
                if(count($rule) == 1) {
                    if(isset($rules[$value])) {
                        return true;
                    }
                } else {
                    $i = 0;
                    foreach ($rule as $k => $v) {
                        if(isset($rules[$v])) {
                            $i++;
                        }
                    }
                    if($i == count($rule)) {
                        return true;
                    }
                }
            }
            return false;
        });
        return enjson(204, $acl);
    }

    /**
     * 读取菜单中
     */
    public function menus()
    {
        $id = $this->request->param('id/d', 0);
        $menu = [];
        if($id) {
            $info = SystemTenantGroup::where(['id' => $id])->apps()->find();
            $menu = $info ? array_flip($info->menu) : [];
        }
        $data = [];
        $siderbar = $this->app->configs->siderbar($this->request->app->appname);
        if(empty($siderbar)) {
            $tenant = app('configs')->tenant($this->request->app->appname, 'tenant');
            if(!empty($tenant)) {
                foreach ($tenant as $key => $value) {
                    $data[$key]['name'] = $value['name'];
                    $data[$key]['nocheck'] = true;
                    if(!empty($value['menu'])) {
                        foreach ($value['menu'] as $k => $val) {
                            $data[$key]['children'][$k]['name'] = $val['name'];
                            $data[$key]['children'][$k]['rule']  =  md5($val['url']);
                            if(empty($val['url'])) {
                                $data[$key]['children'][$k]['nocheck']  = true;
                            } else {
                                $data[$key]['children'][$k]['rule']    = md5($val['url']);
                                $data[$key]['children'][$k]['checked'] = isset($menu[md5($val['url'])]);
                            }
                        }
                    }
                }
            }
        } foreach ($siderbar as $key => $value) {
            $data[$key]['name']     = $value['name'];
            $data[$key]['anchor']   = $value['anchor'];
            $data[$key]['nocheck']  = true;
            $children = app('configs')->tenant($this->request->app->appname, $value['anchor']=='tenant' ? 'tenant' : 'tenant_'.$value['anchor']);
            if(!empty($children)) {
                foreach ($children as $k => $v) {
                    $data[$key]['children'][$k]['name']    = $v['name'];
                    $data[$key]['children'][$k]['nocheck'] = true;
                    if(!empty($v['menu'])) {
                        foreach ($v['menu'] as $i => $val) {
                            $data[$key]['children'][$k]['children'][$i]['name'] = $val['name'];
                            if(empty($val['url'])) {
                                $data[$key]['children'][$k]['children'][$i]['nocheck']  = true;
                            } else {
                                $data[$key]['children'][$k]['children'][$i]['rule']     = md5($val['url']);
                                $data[$key]['children'][$k]['children'][$i]['checked']  = isset($menu[md5($val['url'])]);
                            }
                        }
                    }
                }
            }
        }
        return enjson(204, $data);
    }

    /**
     * 获取指定手机短信
     */
    public function getsms()
    {
        $phone_id = $this->request->param('phone_id/s');
        $this->validate([
            'phone_id' => $phone_id
        ], 'Account.getsms');
        $tenant = SystemTenant::where([['phone_id','=',$phone_id],['id','<>',$this->request->tenant->id]])->find();
        if (!$tenant) {
            return enjson(403, 'Phone account not found');
        }
        $result = SystemTenantApps::where(['apps_id' => $this->request->apps->id,'tenant_id'=> $tenant->id])->find();
        if ($result) {
            return enjson(403, 'Binding the same account repeatedly is forbidden');
        }
        $rel = app('sms')->getCode($phone_id);
        if(IS_DEBUG) {
            return enjson(202, 'Debug code:'.$rel['code']);
        }
        return enjson(204);
    }
}
