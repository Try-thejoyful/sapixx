<?php
/**
 * @copyright   Copyright (c) 2017-2030   All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * Web
 */
namespace app\demo\web\web;
use think\facade\Request;
use base\WebController;

class Index extends WebController
{

    /**
     * Home
     */
    public function index()
    {
        return 'Web';
    }
}
