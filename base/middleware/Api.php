<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 租户中间件
 */

namespace base\middleware;

use think\App;
use think\facade\Request;
use base\model\SystemApps;

class Api
{

    /** @var App */
    protected $app;

    public function __construct(App $app)
    {
        $this->app  = $app;
    }

    public function handle($request, \Closure $next)
    {
        $module     = app('http')->getName();
        $controller = $request->controller();
        $action     = $request->action();
        //返回JSON类型
        $server = $request->server();
        $server['HTTP_ACCEPT'] = 'application/json';
        $request->withServer($server);
        // $request->apps  = self::checkAuth();
        //把参数传到控制器中
        $request->config = (object)$this->app->config->get('config');
        $request->web    = (object)$request->config->site;
        // $request->apps  = $this->getWeapp();
        // if (!$request->apps) {
        //     return enjson('403', '应用已停止服务');
        // }
        // $request->user  = $this->app->api->checkToken();
        return $next($request);
    }

    /**
     * 身份验证
     */
    public static function checkAuth()
    {
        
    }

    /**
     * 读取APP归属
     * @return void
     */
    /* */
    protected function getWeapp()
    {
        $appid  = Request::param('secret_id/d', 0);
        if (empty($appid)) {
            $header = Request::header();
            if (empty($header['secret-id']) && empty($header['secret-id'])) {
                return false;
            }
            $condition['service_id'] = app('filter')->filter_escape($header['secret-id']);
        } else {
            $condition['id'] = $appid;
        }
        $condition['is_lock'] = 0;
        return SystemApps::where($condition)->find();
    }


    public function end(\think\Response $response)
    {
        // 回调行为
    }
}
