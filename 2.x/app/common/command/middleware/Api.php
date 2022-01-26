<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * API中间件
 */
namespace app\common\command\middleware;
use think\App;
use think\facade\Request;
use think\facade\Route;
use app\common\model\SystemMemberMiniapp;

class Api{

    /** 
     * @var App 
    */
    protected $app;

    public function __construct(App $app)
    {
        $this->app  = $app;
    }

    public function handle($request, \Closure $next){
        //当前请求方法
        $module     = app('http')->getName();
        $controller = $request->controller();
        $action     = $request->action();
        //读取站点信息
        $request->config = (object)$this->app->config->get('config');
        $request->web    = $request->config->site;
        //读取应用API-ID
        $request->weapp  = $this->getWeapp();
        if(!$request->weapp){
            return enjson('403','应用已停止服务');
        }
        //登录用户
        $request->user = $this->app->api->checkToken() ?: false;
        return $next($request);
    }

    /**
     * 读取APP归属
     * @return void
     */
    protected function getWeapp() {
        $appid  = Request::param('app/d',0);
        if(empty($appid)){
            $header = Request::header();
            if(empty($header['secret-id']) && empty($header['secret-id'])){
                return false;
            }
            $condition['service_id'] = app('filter')->filter_escape($header['secret-id']);
        }else{
            $condition['id'] = $appid;
        }
        $condition['is_lock'] = 0;
        return SystemMemberMiniapp::where($condition)->find();
    }
}