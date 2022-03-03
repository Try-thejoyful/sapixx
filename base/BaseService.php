<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 服务引入
 */
declare(strict_types=1);

namespace base;

use think\Service;
use base\service\CheckAdmin;
use base\service\CheckTenant;
use base\service\CheckJwt;
use base\service\AppConfig;


/**
 * 微信应用基础服务
 */
class BaseService extends Service
{

    //快速绑定
    public $bind = [
        'admin'   => CheckAdmin::class,   //后台登录控制
        'tenant'  => CheckTenant::class,  //租户登录控制
        'jwt'     => CheckJwt::class,     //客户端身份认证
        'configs' => AppConfig::class,    //获取跨应用配置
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
