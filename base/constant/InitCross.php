<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 跨域支持
 */
declare (strict_types = 1);

namespace base\constant;
use Closure;
use think\Request;
use think\Response;

/**
 * 跨域请求支持
 */
class InitCross
{

    protected $header = [
        'Access-Control-Allow-Credentials' => 'true',
        'Access-Control-Max-Age'           => 1800,
        'Access-Control-Allow-Methods'     => 'GET, POST, PATCH, PUT, DELETE, OPTIONS',
        'Access-Control-Allow-Headers'     => 'Authorization,Content-Type,If-Match, If-Modified-Since, If-None-Match, If-Unmodified-Since, X-CSRF-TOKEN, X-Requested-With, sapixx-apiid, sapixx-token',
    ];

    /**
     * 允许跨域请求
     * @access public
     * @param Request $request
     * @param Closure $next
     * @param array   $header
     * @return Response
     */
    public function handle($request, Closure $next)
    {
        if (strtoupper($request->method()) == "OPTIONS") {
            return $next($request);
        }
        return $next($request)->header($this->header);
    }
}
