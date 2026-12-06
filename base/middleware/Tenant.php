<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 租户中间件
 */
declare (strict_types = 1);

namespace base\middleware;
use base\model\SystemApps;
use base\model\SystemPlugins;
use base\model\SystemTenantApps;
use think\App;
use think\facade\Request;
use think\facade\View;

class Tenant {
    /** @var App */
    protected $app;

    public function __construct(App $app) {
        $this->app = $app;
    }

    /**
     * 租户权限判断
     * @param \think\Request $request 请求
     * @param \Closure $next 下一个中间件
     * @return mixed
     */
    public function handle($request, \Closure $next) {
        //读取站点Message
        $request->config  = (object) $this->app->config->get('config');
        $request->configs = (object) $this->app->config->get('version');
        $request->web     = $request->config->site;
        //当前请求方法
        $module     = strtolower(trim($this->app->http->getName()));
        $controller = strtolower(trim($request->controller()));
        $action     = strtolower(trim($request->action()));
        //不需要登录验证的页面
        $noLogin = ['tenant' => ['index' => ['login', 'register', 'logout', 'forgot', 'wechatqrcode', 'checkwechatqrcode', 'getsms', 'getphonesms']]];
        //如果当前访问是无需登录验证则直接返回
        if (isset($noLogin[$module])) {
            if (isset($noLogin[$module][$controller]) && in_array($action, $noLogin[$module][$controller])) {
                View::assign(['web' => $request->web, 'configs' => (array) $request->configs]);
                return $next($request);
            }
        }
        $script          = '<script type="text/javascript">if(top.location.href!=self.location.href){top.location="' . (string) url('tenant/index/logout') . '"}else{window.location.href="' . (string) url('tenant/index/logout') . '"}</script>';
        $request->tenant = $this->app->tenant->getLogin(); //登录租户
        if (empty($request->tenant)) {
            $this->app->tenant->clearLogin();
            return response($script);
        }
        $request->tenant->is_manage = true;
        $request->tenant->group_id  = 0;
        $request->apps              = $this->app->tenant->getApps(); //Tenant apps
        if ($request->apps) {
            $selfapp = SystemTenantApps::where(['tenant_id' => $request->tenant->id, 'apps_id' => $request->apps->id])->cache(120)->field('id,group_id')->find();
            if ($selfapp) {
                $request->tenant->is_manage = false;
                $request->tenant->group_id  = $selfapp->group_id;
            }
        }
        //子帐号Locked后退出
        if (! $request->tenant->is_manage && ! $request->apps) {
            $this->app->tenant->clearLogin();
            return response($script);
        }
        $request->app = $request->apps ? $request->apps->app : false;
        if ($request->import == 'plugin' && $request->apps) {
            //Activate app的Plugin判断
            $request->plugins = SystemPlugins::where(['apps_id' => $request->apps->id, 'plugin_id' => $request->plugin->id, 'is_lock' => 0])->find();
            if (empty($request->plugins)) {
                $this->errorInfo(403, 'This plugin feature is not enabled');
            }
            //判断是否子管理(子管理,权限组,Plugin权限)
            if (! $request->tenant->is_manage) {
                if (empty($request->plugins->group_ids)) {
                    $this->errorInfo(403, 'Ask an administrator to grant access');
                }
                if (! in_array($request->tenant->group_id, $request->plugins->group_ids)) {
                    $this->errorInfo(403, 'No permission to access this plugin feature');
                }
            }
        } else {
            //是否跨App访问
            if ($request->app && ! isset(array_flip(SYSAPP)[$module]) && $module != $request->app->appname) {
                $this->errorInfo(403, 'App not activated, or enter the app management center');
            }
        }
        //判断App过期
        if ($request->apps && $request->apps->getData('end_time') <= time()) {
            $this->app->tenant->clearApps();
            SystemApps::where(['id' => $request->apps->id])->update(['is_lock' => 1]);
            $this->errorInfo(403, 'Your app expired on ' . $request->apps->end_time . '. Please renew first.');
        }
        View::assign([
            'tenant'     => $request->tenant,
            'apps'       => $request->apps,
            'app'        => $request->app,
            'web'        => $request->web,
            'configs'    => (array) $request->configs,
            'breadcrumb' => $this->breadcrumb(),
        ]);
        return $next($request);
    }

    /**
     * 打印错误(兼容性代码)
     * @param int $code 错误码
     * @param string $message 错误Message
     * @return void
     */
    public function errorInfo(int $code, $message) {
        return (IS_AJAX || IS_JSON) ? exitjson($code, $message) : abort($code, $message);
    }

    /**
     * 面包屑
     */
    public function breadcrumb() {
        $menu       = $this->app->configs->tenant($this->app->http->getName());
        $breadcrumb = [];
        foreach ($menu as $value) {
            if (isset($value['menu'])) {
                foreach ($value['menu'] as $v) {
                    if (! empty($v['url']) && $v['url'] == Request::baseUrl()) {
                        $breadcrumb[] = ['name' => $value['name']];
                        $breadcrumb[] = $v;
                    }
                }
            }
        }
        //前面追加
        if (! empty($breadcrumb) && $this->app->tenant->getApps()) {
            array_unshift($breadcrumb, ['name' => $this->app->tenant->getApps('title'), 'icon' => 'house', 'url' => (string) url('tenant/index/welcome')]);
        }
        return $breadcrumb;
    }

    public function end(\think\Response $response) {
        // 回调行为
    }
}
