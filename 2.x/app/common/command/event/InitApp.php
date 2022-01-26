<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 初始化应用,并设置常用常量
 */
namespace app\common\command\event;
use think\facade\Env;
use think\facade\Config;

class InitApp{

    /**
     * 初始化行为入口
     */
    public function handle()
    {
        // 初始化系统常量
        $this->initPathConst();
        // 检测应用安装
        $this->checkInstall();
        //设置DEBUG环境
        $this->initDebugEnv();
    }

   /**
     * 检查是否已经正常安装系统
     */
    private function checkInstall()
    {
        //检测是否是新安装
        if(file_exists(PATH_PUBLIC."install") && !file_exists(PATH_PUBLIC."install/install.lock")){
            Header("Location:/install");
            exit();
        }
    }

   /**
     * 初始化路径常量
     */
    private function initPathConst()
    {
        // 基础常量
        defined('DS') or define('DS',DIRECTORY_SEPARATOR);
        defined('PATH_TOOT') or define('PATH_TOOT',root_path());
        defined('PATH_APP') or define('PATH_APP',app_path());
        defined('PATH_PUBLIC') or define('PATH_PUBLIC',public_path());
        defined('PATH_RUNTIME') or define('PATH_RUNTIME', PATH_TOOT."runtime".DS);
        defined('PATH_THEMES') or define('PATH_THEMES', PATH_TOOT.'themes'.DS);
        defined('PATH_RES') or define('PATH_RES', PATH_PUBLIC.'res'.DS); 
        defined('PATH_STATIC') or define('PATH_STATIC', PATH_PUBLIC.'static'.DS); 
        defined('PATH_COMMON') or define('PATH_COMMON', PATH_PUBLIC.'common'.DS); 
        //数据表前缀
        defined('DB_PREFIX') or define('DB_PREFIX',env('database.prefix',''));
        //是否调试模式
        defined('IS_DEBUG') or  define('IS_DEBUG',Env::get('APP_DEBUG'));
    }

     /**
     * 调试模式缓存
     */
    private function initDebugEnv(){
        if (IS_DEBUG) {
        // 如果是调试模式将version置为当前的时间戳可避免缓存
            Config::set(['version' => time()],'site');
            //如果是调试模式将关闭视图缓存
            Config::set(['tpl_cache' => false],'view');
            // 如果是开发模式那么将异常模板修改成官方的
            Config::set(['exception_tmpl' => app()->getThinkPath().'tpl/think_exception.tpl','http_exception_template' => [],'show_error_msg' => true],'app');
        }
    }
}