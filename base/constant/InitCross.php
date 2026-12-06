<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 跨域支持
 */

declare (strict_types = 1);

namespace base\constant;
use Closure;
use think\Config;
use think\facade\Session;
use think\Request;
use think\Response;

/**
 * 跨域请求支持
 */
class InitCross {
    protected mixed $cookieDomain;

    protected array $header = [
        'Access-Control-Allow-Credentials' => 'true',
        'Access-Control-Max-Age'           => 1800,
        'Access-Control-Allow-Methods'     => 'GET, POST, PATCH, PUT, DELETE, OPTIONS',
        'Access-Control-Allow-Headers'     => 'Authorization,Content-Type,If-Match, If-Modified-Since, If-None-Match, If-Unmodified-Since, X-CSRF-TOKEN, X-Requested-With,sapixx-apiid, sapixx-token, sapixx-cookie',
    ];

    public function __construct(Config $config) {
        $this->cookieDomain = $config->get('cookie.domain', '');
    }

    /**
     * 允许跨域请求
     * @access public
     * @param Request $request
     * @param Closure $next
     * @param array|null $header
     * @return Response
     */
    public function handle(Request $request, Closure $next, ?array $header = []): Response {
        $header = ! empty($header) ? array_merge($this->header, $header) : $this->header;
        //跨域问题
        if (! isset($header['Access-Control-Allow-Origin'])) {
            $origin = $request->header('origin');
            if ($origin && ('' == $this->cookieDomain || str_contains($origin, $this->cookieDomain))) {
                $header['Access-Control-Allow-Origin'] = $origin;
            } else {
                $header['Access-Control-Allow-Origin'] = '*';
            }
        }
        //跨域SESSION共享问题
        $cookie_id = $request->header('sapixx-cookie');
        if (isset($cookie_id)) {
            if (preg_match('/^([a-zA-Z0-9]){18,32}$/', $cookie_id)) {
                Session::setId(md5($cookie_id));
            } else {
                exitjson(403, 'Custom header sapixx-cookie must be an 18-32 character string');
            }
        }
        return $next($request)->header($header);
    }
}
