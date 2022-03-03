<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 
 * 微信控制器
 */

namespace base\middleware;

use think\App;
use think\facade\View;

class WechatMp
{

    /** @var App */
    protected $app;

    public function __construct(App $app)
    {
        $this->app  = $app;
    }

    public function handle($request, \Closure $next)
    {
        //读取站点信息
        $request->config  = (object)$this->app->config->get('config');
        $request->configs = (object)$this->app->config->get('version');
        $request->web     = $request->config->site;
        //读取站点信息
        View::assign(['web' => $request->web,'configs' => (array)$request->configs]);
        return $next($request);
    }

    public function end(\think\Response $response)
    {
        // 回调行为
    }
}
