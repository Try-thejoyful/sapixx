<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * Plugin store
 */
declare(strict_types=1);


namespace base\app\tenant\controller;

use base\model\SystemPlugin;
use base\model\SystemPlugins;
use base\model\SystemTenant;
use base\model\SystemTenantBill;
use base\model\SystemTenantGroup;
use util\Ary;

class Plugin extends Common
{
    protected $middlewares = ['base\app\tenant\middleware\Manage'];

    /**
     * Plugin store
     * @access public
     */
    public function index()
    {
        //缺少App上下文(未从Tenant apps入口进入)时给出可读Notice,避免在false上取属性
        if (empty($this->request->apps)) {
            $this->error('Please enter from the application management portal');
        }
        $view['list']     = SystemPlugins::where(['apps_id' => $this->request->apps->id,'tenant_id' => $this->request->tenant->id])->order('id desc')->paginate($this->pages);
        $view['is_group'] = SystemTenantGroup::apps()->count();
        $this->bread([['name' =>'Plugin center'],['name' =>'My plugins']]);
        return view()->assign($view);
    }

    /**
     * Plugin store
     * @access public
     */
    public function store()
    {
        //缺少App上下文时给出可读Notice,避免在false上取属性
        if (empty($this->request->apps) || empty($this->request->app)) {
            $this->error('Please enter from the application management portal');
        }
        $plugin_id    = SystemPlugins::where(['apps_id' => $this->request->apps->id,'tenant_id' => $this->request->tenant->id])->column('plugin_id');
        $view['list'] = SystemPlugin::where(['is_lock' => 0])->whereNotIn('id', $plugin_id)->whereFindInSet('app_ids', $this->request->app->id)->order('sort desc,id desc')->paginate($this->pages);
        $this->bread([['name' =>'Plugin center'],['name' =>'Plugin store']]);
        return view()->assign($view);
    }

    /**
     * 权限组
     * @access public
     */
    public function group()
    {
        $info = SystemPlugins::where(['id' => $this->paramInt('id')])->apps()->find();
        if(!$info) {
            $this->error('Plugin not found');
        }
        if (IS_POST) {
            $group = $this->request->param('group/a');
            if (empty($group)) {
                return enjson(403, 'Select at least one group');
            }
            $info->group_ids = Ary::array_int($group);
            $info->save();
            return enjson(200);
        } else {
            $view['list'] = SystemTenantGroup::apps()->select();
            $view['info'] = $info;
            return view()->assign($view);
        }
    }

    /**
     * 购买Plugin
     * @param integer $id
     */
    public function onbuy()
    {
        $win = $this->paramInt('win');
        if (request()->isPost()) {
            $data = [
                'plugin_id'    => $this->request->param('plugin_id/d'),
                'safepassword' => $this->request->param('safepassword/s'),
                'agree'        => $this->request->param('agree/d', 0)
            ];
            $this->validate($data, 'Apps.plugin');
            //判断Security password是否正确
            if(!password_verify(md5($data['safepassword']), $this->request->tenant->safe_password)) {
                return enjson(403, 'Incorrect security password');
            }
            //读取App
            $plugin  = SystemPlugin::where(['id' => $data['plugin_id']])->find();
            if (empty($plugin)) {
                return enjson(403, 'Plugin to activate was not found');
            }
            //判断关联Plugin是否开通
            $together = $plugin->config['together']??[];
            if(!empty($together)) {
                $plugins = SystemPlugin::where(['is_lock' => 0,'appname' => $together])->order('sort desc,id desc')->select();
                $appname = array_column($plugins->toArray(), 'appname');
                if(count($together) != count($appname)) {
                    return enjson(403, 'Related plugin not found');
                }
                foreach ($appname as $value) {
                    if(!is_plugin($value, true)) {
                        return enjson(403, 'Install related plugins before enabling this one');
                    };
                }
            }
            //判断关联插件是否开通
            if(SystemPlugins::where(['apps_id' => $this->request->apps->id,'plugin_id' => $plugin->id,'tenant_id' => $this->request->tenant->id])->count()) {
                return enjson(403, $this->request->apps->title.'This plugin was already enabled for the app');
            }
            //判断帐号额度,如果价格<=0,就不在查询数据库
            if ($plugin->price > 0) {
                if (!SystemTenant::moneyDec($this->request->tenant->id, $plugin->price)) {
                    return enjson(403, 'Insufficient balance; please top up.');
                }
                SystemTenantBill::create([
                    'tenant_id' => $this->request->tenant->id,
                    'state'     => 1,
                    'money'     => -$plugin->price,
                    'message'   => 'App "'.$this->request->apps->title.'" enable "'.$plugin->title.'" plugin',
                    'order_sn'  => uuid()
                ]);
            }
            //创建开通Plugin
            SystemPlugins::create([
                'plugin_id' => $plugin->id,
                'apps_id'   => $this->request->apps->id,
                'tenant_id' => $this->request->tenant->id
            ]);
            return $win ? enjson(202) : enjson(200, ['url' => (string)url('plugin/index')]);
        } else {
            $id   =  $this->request->param('id/d', 0);
            $info = SystemPlugin::where(['id' => $id])->find();
            if(!$info) {
                $this->error('Plugin not found');
            }
            $plugins = SystemPlugins::where(['apps_id' => $this->request->apps->id,'plugin_id' => $id])->find();
            if($plugins) {
                $this->error('This plugin is already enabled');
            }
            //读Unfollow联插件
            $view['plugin'] = [];
            $together = $info->config['together']??[];
            if(!empty($together)) {
                $plugin = SystemPlugin::where(['is_lock' => 0,'appname' => $together])->order('sort desc,id desc')->select();
                $appname = array_column($plugin->toArray(), 'appname');
                if(count($together) != count($appname)) {
                    $this->error('Related plugin feature not found; enable is blocked.');
                }
                $view['plugin'] = $plugin;
            }
            $view['info'] = $info;
            $view['win']  = $win;
            if(!$win) {
                $this->bread([['name' =>'Plugin center'],['name' =>'Enable plugin']]);
            }
            return view()->assign($view);
        }
    }
}
