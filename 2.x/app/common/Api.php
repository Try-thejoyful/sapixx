<?php
/**
 * @copyright   Copyright (c) 2018 https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 后台管理基础控制器
 */
namespace app\common;
use app\common\command\BaseController;

class Api extends BaseController{

    protected $middleware = ['api'];
    //protected $middleware = ['api' => ['only' => ['仅执行的方法'],'except' => ['不执行的方法']]];

    /**
     * 应用公共接口
     * 小程序配置信息
     */
    public function config(){
        app('api')->apiSign();
        $wxconfig = [
            'app_name'     => $this->request->weapp->appname,
            'navbar_color' => $this->request->weapp->navbar_color ? $this->request->weapp->navbar_color : '#ffffff',
            'navbar_style' => $this->request->weapp->navbar_style ? $this->request->weapp->navbar_style : '#000000',
        ];
        return enjson(200,$wxconfig);
    }

    /**
     * 检查应用是否登录
     * @return void
     */
    public function checkLogin(){
        app('api')->apiSign();
        return enjson($this->request->user ? 200 : 401);
    }
}