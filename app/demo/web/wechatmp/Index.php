<?php
/**
 * @copyright   Copyright (c) 2017-2030   All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * 公众号
 */
namespace app\demo\web\wechatmp;
use base\WechatController;

class Index extends WechatController
{

    protected $acl = ['index'];   //控制是否需要登录
    
    /**
     * Home
     */
    public function index()
    {
        return '公众号';
    }
}
