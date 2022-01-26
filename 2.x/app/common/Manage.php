<?php
/**
 * @copyright   Copyright (c) 2018 https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 后台管理基础控制器
 */
namespace app\common;
use app\common\command\BaseController;

class Manage extends BaseController{

    protected $middleware = ['manage'];
    
}
