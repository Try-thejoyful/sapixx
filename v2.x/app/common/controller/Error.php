<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 后台公共调用模块
 */
namespace app\common\controller;
use app\common\Web;

class Error extends Web{
    
    /**
     * 默认错误
     */
    public function index(){
        $this->error('未找到你访问模块');
    }

    /**
     * 你方法的方法不存在
     * @param [type] $method
     * @param [type] $args
     * @return void
     */
    public function __call($method, $args)
    {
        $this->error('未找到你访问的页面');
    }
}