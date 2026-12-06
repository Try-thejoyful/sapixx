<?php

/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 控制器基类
 **/

declare(strict_types=1);

namespace base;

use think\App;
use think\exception\HttpResponseException;
use think\exception\ValidateException;
use think\facade\Config;
use think\facade\Request;
use think\facade\View;
use think\Response;
use think\Validate;

/**
 * 控制器基础类
 */
abstract class BaseController
{
    /**
     * Request实例
     * @var \think\Request
     */
    protected $request;

    /**
     * App实例
     * @var \think\App
     */
    protected $app;

    /**
     * 是否批量验证
     * @var bool
     */
    protected $batchValidate = false;

    /**
     * 默认翻页参数
     * @var array
     */
    protected $pages = [];

    /**
     * 当前页面
     * @var integer
     */
    protected $page = 0;

    /**
     * 请求的参数
     * @var array
     */
    protected $param;

    /**
     * 中间件定义
     * @var array
     */
    protected $middleware = [];

    /**
     * 在子控制器中定义中间件
     * @var array
     */
    protected $middlewares = [];

    /**
     * 设置方法的请求类型
     * @var array
     */
    protected $method = [];

    /**
     * 构造方法
     * @access public
     * @param  App $app App实例
     */
    public function __construct(App $app)
    {
        $this->app     = $app;
        $this->request = $this->app->request;
        $this->initRequestConfig();
        $this->initControllerParam();
        $this->checkMethodRules();
        $this->middlewares();
        $this->initialize();
    }

    /**
     * 初始化
     */
    protected function initialize()
    {
        //...控制器初始化方法
    }

    /**
     * 设置控制器常用参数
     */
    protected function initControllerParam()
    {
        $this->param = $this->request->param();
        $this->pages = $this->setPage();
        $this->page  = $this->request->param('page/d', 1);
    }

    /**
     * 读取整型请求参数
     * 路由参数直接声明为 int 形参时,非数字入参会抛 TypeError 变成 500,此处统一校验
     * @param string $name 参数名
     * @param integer $default 缺省值
     * @return integer
     * @throws HttpResponseException
     */
    protected function paramInt(string $name, int $default = 0)
    {
        $value = $this->request->param($name, '');
        if ($value === '' || $value === null) {
            return $default;
        }
        if (! is_scalar($value) || ! ctype_digit((string) $value)) {
            $this->error('Invalid parameter: ' . $name . ' must be an integer');
        }
        return (int) $value;
    }

    /**
     * 初始化请求配置
     */
    protected function initRequestConfig()
    {
        $json = false !== stripos($this->request->header('content-type', ''), 'application/json');
        // 定义是否GET请求
        defined('IS_GET') or define('IS_GET', $this->request->isGet());
        // 定义是否POST请求
        defined('IS_POST') or define('IS_POST', $this->request->isPost());
        // 定义是否AJAX请求
        defined('IS_AJAX') or define('IS_AJAX', $this->request->isAjax() ?: $json);
        // 定义是否JSON请求
        defined('IS_JSON') or define('IS_JSON', $this->request->isJson() ?: $json);
        // 定义是否PAJAX请求
        defined('IS_PJAX') or define('IS_PJAX', $this->request->isPjax());
        // 定义是否PUT请求
        defined('IS_PUT') or define('IS_PUT', $this->request->isPut());
        // 定义是否DELETE请求
        defined('IS_DELETE') or define('IS_DELETE', $this->request->isDelete());
        // 定义是否HEAD请求
        defined('IS_HEAD') or define('IS_HEAD', $this->request->isHead());
        // 定义是否PATCH请求
        defined('IS_PATCH') or define('IS_PATCH', $this->request->isPatch());
        // 定义是否为手机访问
        defined('IS_MOBILE') or define('IS_MOBILE', $this->request->isMobile());
        // 定义是否为cli
        defined('IS_CLI') or define('IS_CLI', $this->request->isCli());
        // 定义是否为cgi
        defined('IS_CGI') or define('IS_CGI', $this->request->isCgi());
        // 控制器name
        defined('APP_NAME') or define('APP_NAME', $this->app->http->getName());
        // 定义控制器名
        defined('CTRL_NAME') or define('CTRL_NAME', $this->request->controller());
        // 定义操作方法名
        defined('ACT_NAME') or define('ACT_NAME', $this->request->action());
        //访问的URL
        defined('URL') or define('URL', APP_NAME . '/' . strtolower($this->request->controller() . '/' . $this->request->action()));
    }

    /**
     * 控制器中添加中间件
     * ————————————————————————————
     * 可以向中间件传参数,是否需要可以根据中间件方法handle中第三个参数决定
     * $this->middleware('base\middleware\Acl::class','arg1','arg2','arg3')
     * $this->middleware('base\middleware\Acl::class')->only('fn1','fn2') or ->except('fn3','fn4');
     * only('includeAction1','includeAction2') or ->except('excludeAction1','excludeAction2');
     * ————————————————————————————
     * @param string|object $middleware
     * @param array ...$params
     */
    protected function middleware($middleware, ...$params)
    {
        $options            = [];
        $this->middleware[] = [
            'middleware' => [$middleware, $params],
            'options'    => &$options,
        ];
        return new class($options) {
            protected array $options;
            public function __construct(array &$options)
            {
                $this->options = &$options;
            }
            /**
             * 仅生效指定方法
             * @param string|array $methods
             * @return $this
             */
            public function only($methods)
            {
                $this->options['only'] = is_array($methods) ? $methods : func_get_args();
                return $this;
            }
            /**
             * 排除指定方法
             * @param string|array $methods
             * @return $this
             */
            public function except($methods)
            {
                $this->options['except'] = is_array($methods) ? $methods : func_get_args();
                return $this;
            }
        };
    }

    /**
     * App控制器中添加中间件(避免和middleware冲突)
     */
    protected function middlewares()
    {
        if (! empty($this->middlewares)) {
            $this->middleware = array_merge($this->middleware, $this->middlewares);
        }
    }

    /**
     * 强制验证当前访问的控制器方法method
     */
    private function checkMethodRules(): void
    {
        if (empty($this->method) && ! is_array($this->method)) {
            return;
        }
        $action = strtolower($this->request->action());
        if (! isset($this->method[$action])) {
            return;
        }
        $method = strtoupper($this->method[$action]);
        if (empty($method)) {
            return;
        }
        $currentMethod = strtoupper($this->request->method());
        if ($method === $currentMethod) {
            return;
        }
        $this->error('illegal request method');
    }

    /**
     * 获取当前的 response 输出类型
     * @access protected
     * @return string
     */
    protected function getResponseType()
    {
        return (IS_AJAX || IS_JSON) ? Config::get('app.default_ajax_return') : Config::get('app.default_return_type');
    }

    /**
     * Success跳转的快捷方法
     * @access protected
     * @param mixed  $msg    message
     * @param string $url    跳转的 URL 地址
     * @param mixed  $title  标题
     * @throws HttpResponseException
     */
    protected function success(string $msg = 'Success', string $title = 'Success', ?string $url = null)
    {
        if (empty($url)) {
            $url = Request::isAjax() ? '' : 'javascript:history.back(-1);';
        } elseif (! str_contains($url, '://') && ! str_starts_with($url, '/')) {
            $url = (string) url($url);
        }
        $type   = $this->getResponseType();
        $result = ['code' => 200, 'message' => $msg, 'msg' => $msg, 'title' => $title, 'url' => $url];
        if ('html' == strtolower($type)) {
            $result = View::layout(false)->fetch(Config::get('app.return_tmpl'), $result);
        }
        $response = Response::create($result, $type);
        throw new HttpResponseException($response);
    }

    /**
     * 操作错误跳转的快捷方法
     * @access protected
     * @param mixed  $msg    message
     * @param mixed  $title  标题
     * @param string $url    跳转的 URL 地址
     * @throws HttpResponseException
     */
    protected function error($msg = 'Failed', string $title = 'Failed', ?string $url = null)
    {
        if (empty($url)) {
            $url = Request::isAjax() ? '' : 'javascript:history.back(-1);';
        } elseif (! str_contains($url, '://') && ! str_starts_with($url, '/')) {
            $url = (string) url($url);
        }
        $type   = $this->getResponseType();
        $result = ['code' => 404, 'message' => $msg, 'msg' => $msg, 'title' => $title, 'url' => $url];
        if ('html' == strtolower($type)) {
            $result = View::layout(false)->fetch(Config::get('app.return_tmpl'), $result);
        }
        $response = Response::create($result, $type);
        throw new HttpResponseException($response);
    }

    /**
     * 操作跳转的快捷方法
     * @access protected
     * @param mixed  $msg    message
     * @param string $url    跳转的 URL 地址
     * @param mixed  $data   返回的数据
     * @param int    $wait   跳转等待时间
     * @throws HttpResponseException
     */
    protected function jump($msg = 'Failed', ?string $url = null, $data = [], $wait = 3)
    {
        if (empty($url)) {
            $url = Request::isAjax() ? '' : 'javascript:history.back(-1);';
        } elseif (! str_contains($url, '://') && ! str_starts_with($url, '/')) {
            $url = (string) url($url);
        }
        $type   = $this->getResponseType();
        $result = ['code' => 302, 'message' => $msg, 'msg' => $msg, 'data' => $data, 'url' => $url, 'wait' => $wait];
        if ('html' == strtolower($type)) {
            $result = View::layout(false)->fetch(Config::get('app.jump_tmpl'), $result);
        }
        $response = Response::create($result, $type);
        throw new HttpResponseException($response);
    }

    /**
     * 验证数据
     * @access protected
     * @param  array        $data     数据
     * @param  string|array $validate 验证器名或者验证规则数组
     * @param  array        $message  message
     * @param  bool         $batch    是否批量验证
     * @return array|string|true
     * @throws ValidateException
     */
    protected function validate(array $data, $validate, array $message = [], bool $batch = false)
    {
        if (is_array($validate)) {
            $validates = new Validate();
            $validates->rule($validate);
        } else {
            if (str_contains($validate, '.')) {
                [$validate, $scene] = explode('.', $validate);
            }
            $class     = str_contains($validate, '\\') ? $validate : $this->app->parseClass('validate', $validate);
            $validates = new $class();
            if (! empty($scene)) {
                $validates->scene($scene);
            }
        }
        $validates->message($message);
        if ($batch || $this->batchValidate) {
            $validates->batch(true);
        }
        return $validates->failException(true)->check($data);
    }

    /**
     * Set pagination data
     * @param integer $num
     * @param array $query
     * @return array
     */
    protected function setPage(int $num = 10, array $query = []): array
    {
        return ['list_rows' => $num, 'query' => $query ?: $this->param]; //默认翻页参数
    }

    /**
     * 空的控制器方法
     * @param string $method
     * @param array  $args
     */
    public function __call($method, $args)
    {
        abort(404, 'Requested URL not found "' . $method . '" resource');
    }
}
