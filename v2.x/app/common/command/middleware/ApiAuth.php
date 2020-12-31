<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * API中间件判断用户是否登录
 */
namespace app\common\command\middleware;
use think\facade\Request;
use think\facade\Route;
use app\common\model\SystemMemberMiniapp;

class ApiAuth{

    /**
     * 未登陆的禁止访问
     * @param class $request
     * @param \Closure $next
     * @return void
     */
    public function handle($request, \Closure $next){
        if(!app('api')->checkToken()){
            return enjson(401,'未登录');
        }
        $request->user = app('api')->checkToken();
        return $next($request);
    }
}