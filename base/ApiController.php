<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * API接口访问基础控制器
 */

namespace base;

class ApiController extends BaseController
{
    //protected $middleware = ['api' => ['only' => ['需要验证的'],'except' => ['不需要验证']]];
    protected $middleware = ['api'];

    /**
     * 空的控制器方法
     * @param string $method
     * @param array  $args
     * @return void
     */
    public function __call($method, $args){
        return enjson(404);
    }
    
}
