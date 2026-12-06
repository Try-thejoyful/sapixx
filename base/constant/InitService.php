<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 系统服务引入
 */

declare (strict_types = 1);

namespace base\constant;
use base\service\CheckAdmin;
use base\service\CheckJwt;
use base\service\CheckTenant;
use base\service\CheckUser;
use base\service\Configs;
use think\Request;
use think\Service;
use util\Dir;

/**
 * 微信App基础服务
 */
class InitService extends Service {
    //快速绑定
    public $bind = [
        'admin'   => CheckAdmin::class,
        'tenant'  => CheckTenant::class,
        'user'    => CheckUser::class,
        'jwt'     => CheckJwt::class,
        'configs' => Configs::class,
    ];

    /**
     * 注册服务到容器中
     */
    public function register() {
        //$this->app->bind('系统服务name',类名::class);
    }

    /**
     * 启动服务
     */
    public function boot(Request $request) {
        if ($request->isCli()) {
            $commands        = [];
            $loadConfigFiles = function ($basePath) use (&$commands) {
                try {
                    $dirs = Dir::getDir($basePath, FORBIDEN);
                    if (! is_array($dirs)) {
                        $this->app->log->warning("Path[base/constant/InitService] Dir::getDir returned non-array for path: {$basePath}");
                        return;
                    }
                    foreach ($dirs as $value) {
                        $file = $basePath . $value . DS . 'console' . $this->app->getConfigExt();
                        if (file_exists($file)) {
                            $config = require_once $file;
                            if (is_array($config)) {
                                $commands = array_merge($commands, $config); // 合并配置数组
                            } else {
                                $this->app->log->error("Path[base/constant/InitService] Recording file error: {$file}");
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $this->app->log->error("Path[base/constant/InitService Error] loading {$basePath}: " . $e->getMessage());
                }
            };
            // App
            $loadConfigFiles(PATH_APP);
            // 平台
            $loadConfigFiles(PATH_SYSAPP);
            // Plugin
            $loadConfigFiles(PATH_PLUGIN);
            if (! empty($commands)) {
                $this->commands($commands);
            }
        }
    }
}
