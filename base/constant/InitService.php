<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 系统服务引入
 */
declare(strict_types=1);
namespace base\constant;

use think\Service;
use base\service\AppConfig;
use base\service\CheckAdmin;
use base\service\CheckTenant;
use base\service\CheckUser;
use base\service\CheckJwt;
use think\facade\Route;

/**
 * 微信应用基础服务
 */
class InitService extends Service
{

    //快速绑定
    public $bind = [
        'admin'   => CheckAdmin::class,
        'tenant'  => CheckTenant::class,
        'user'    => CheckUser::class,
        'jwt'     => CheckJwt::class,
        'configs' => AppConfig::class,
    ];

    /**
     * 注册系统服务将服务绑定到容器中
     * @return void
     */
    public function register()
    {
        //$this->app->bind('系统服务名称',类名::class);
    }

    /**
     * 在所有的系统服务注册完成之后调用，用于定义启动某个系统服务之前需要做的操作
     * @return void
     */
    public function boot()
    {
        //启动服务,简单某个事件并执行
        // $this->app->event->listen('HttpRun',function () {
        //     $this->app->middleware->add(InitDomain::class);
        // });
    }
}
