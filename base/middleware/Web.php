<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 后台中间件
 */
namespace base\middleware;
use think\App;
use think\facade\View;

class Web
{
    /** @var App */
    protected $app;

    public function __construct(App $app)
    {
        $this->app = $app;
    }

    public function handle($request,\Closure $next)
    {
        //读取站点信息
        $client = $request->client;
        if(empty($client)){
            abort(404,'访问应用不存在或未开通服务');
        }
        //应用信息
        $request->client  = $client;
        $request->apps    = $client->apps;
        $request->app     = $client->app;
        //读取站点信息
        $request->config  = (object)$this->app->config->get('config');
        $request->configs = (object)$this->app->config->get('version');
        $request->web     = $request->config->site;
        View::assign(['web' => $request->web,'app' => $request->app,'configs' => (array)$request->configs]);
        return $next($request);
    }

    public function end(\think\Response $response)
    {
        // 回调行为
    }
}
