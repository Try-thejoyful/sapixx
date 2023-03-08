<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 企业微信基础控制器
 */
namespace base;

class WorkWechatController extends BaseController
{
    //定义默认中间件
    protected $middleware = ['wechat'];
    //在子控制器中定义中间件
    protected $middlewares = [];

    /**
     * 初始化
     * @return void
     */
    protected function initialize(){
        //在子控制器中定义中间件
        if(!empty($this->middlewares)){
            $this->middleware = array_merge($this->middleware,$this->middlewares);
        }
    }
}