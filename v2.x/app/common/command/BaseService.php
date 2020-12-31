<?php
declare (strict_types = 1);

namespace app\common\command;

use think\Service;
use think\facade\Env;
use think\Route;
use think\Validate;

/**
 * 微信应用基础服务
 */
class BaseService extends Service
{

    //快速绑定
    public $bind = [
        'admin'  => \app\common\command\service\Admin ::class,    //后台登录控制
        'manage' => \app\common\command\service\Manage::class,   //SaaS登录控制
        'upload' => \app\common\command\service\Upload::class,   //统一上传服务
        'api'    => \app\common\command\service\Api::class    //API参数签名与鉴权
    ];

    /**
     * 注册系统服务将服务绑定到容器中
     * @return void
     */
    public function register()
    {
        //$this->app->bind('系统服务名称', 类名::class);
    }

    /**
     * 在所有的系统服务注册完成之后调用，用于定义启动某个系统服务之前需要做的操作
     * @return void
     */
    public function boot()
    {

    }
}
