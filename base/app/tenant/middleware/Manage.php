<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 验证当前访问是否App的主管理员
 */
declare(strict_types=1);

namespace base\app\tenant\middleware;

class Manage
{

    public function handle($request, \Closure $next)
    {
        //判断是否有高级权限
        if($request->tenant->lock_config || !$request->tenant->is_manage){
            abort(403,'No account management permission');
        }
        //控制器SaaS是微信One-click auth页面(关闭配置的阻止进入)
        $controller = strtolower(trim($request->controller()));
        if($controller == 'wechat'){
            //缺少App上下文时直接返回可读Notice,不抛异常(否则命中框架兜底变成空响应)
            if(empty($request->apps) || empty($request->app) || empty($request->app->config)){
                return $this->message($request, 'Please enter from the application management portal');
            }
            if(!$request->app->config['is_open_wechat']){
                abort(403,'This app requires manual integration config; one-click auth is not supported');
            }
            //把客户端的配置传到控制器
            $client = $request->apps->client->toArray();
            $request->client = array_combine(array_column($client,'title'),$client);
        }
        return $next($request);
    }

    /**
     * 返回可读Notice(HTML走项目统一Notice模板,ajax返回JSON)
     */
    protected function message($request, string $message)
    {
        $result = ['code' => 404, 'message' => $message, 'msg' => $message, 'title' => 'Failed', 'url' => ''];
        if ($request->isAjax()) {
            return json($result);
        }
        return response(\think\facade\View::layout(false)->fetch(config('app.return_tmpl'), $result));
    }

    public function end(\think\Response $response)
    {
        // 回调行为
    }
}
