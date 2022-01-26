<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 后台公共调用模块
 */
namespace app\common\controller;
use app\common\Web;

class Index extends Web{
    
    /**
     * 后台主框架
     */
    public function index(){
        return redirect('system/passport');
    }
}