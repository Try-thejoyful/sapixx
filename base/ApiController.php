<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * API接口访问基础控制器
 */
namespace base;

class ApiController extends BaseController
{
    //定义默认API中间件
    protected $middleware = ['api'];

    //在子控制器中定义中间件
    protected $middlewares = [];

    //强制登录验证
    protected $acl        = [];

    //免于登录控制
    protected $aclOff     = [];

    //设置方法的请求类型
    protected $method     = [];

    /**
     * 初始化
     * @return void
     */
    protected function initialize(){
        /**
         * 方法1
         * 可以向中间件传参数,是否需要可以根据中间件方法handle中第三个参数决定
         * $this->middleware('acl','参数1','参数2','参数3') 
         * 正确使用方法 only('生效控制器方法1','生效控制器方法2')或->except('不生效制器方法1','不生效制器方法2'); 
         * $this->middleware('acl')->only('fn1','fn2')或->except('fn3','fn4'); 
         */
        //方法2
        if(!empty($this->acl) || !empty($this->aclOff)){
            if(empty($this->acl)){
                $this->middleware['base\middleware\ApiAcl::class'] = ['except' => $this->aclOff];
            }else{
                $this->middleware['base\middleware\ApiAcl::class'] = ['only' => $this->acl];
            }
        }

        //在子控制器中定义中间件
        if(!empty($this->middlewares)){
            $this->middleware = array_merge($this->middleware,$this->middlewares);
        }

        //强制验证当前访问的方法method
        $this->checkMethodRules();
    }

    /**
     * SAPI++引擎版本检查
     */
    public function checkVar()
    {
        return enjson(200,SYSNAME.BASEVER);
    }

    /**
     * 强制验证当前访问的控制器方法method
     * @throws BaseException
     */
    private function checkMethodRules(): void
    {
        if(empty($this->method) && !is_array($this->method)){
            return;
        }
        $action = strtolower($this->request->action());
        if (!isset($this->method[$action])) {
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
}