<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * APIToken验证中间件
 */
namespace base\middleware;

use base\model\SystemUser;
use think\facade\Request;

class ApiToken
{

    public function handle($request, \Closure $next)
    {
        $header = Request::header();
        if (empty($header['sapixx-token'])) {
            return enjson(11101);
        }
        $uid = app('jwt')->deJwt($header['sapixx-token']);
        if(!$uid){
            return enjson(11102);
        }
        $user = SystemUser::where(['id' => $uid,'is_lock' => 0,'is_delete' => 0])->apps()->hidden(['unionid','password','safe_password'])->findOrEmpty();
        if ($user->isEmpty()){
            return enjson(11106);
        }
        $request->user = $user;
        return $next($request);
    }

    public function end(\think\Response $response)
    {
        // 回调行为
    }
}
