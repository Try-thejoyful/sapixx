<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 
 * 应用开始行为
 */
namespace app\common\behavior;

class AppBegin{

    /**
     * 行为入口
     */
    public function run(){
        debug('app_begin');
    }
}