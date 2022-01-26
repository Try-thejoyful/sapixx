<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 管理菜单事件
 */
namespace app\common\command\event;

class Menu
{

    /**
     * 管理菜单
     * @return json
     */
    public function onMenuAdmin(string $miniapp){
        $module_config = PATH_APP.$miniapp.'/config/admin.php';
        return is_file($module_config) ? include $module_config : [];
    }

    /**
     * 管理菜单
     * @return json
     */
    public function onMenu(string $miniapp){
        $module_config = PATH_APP.$miniapp.'/config/menu.php';
        return is_file($module_config) ? include $module_config : [];
    }

    /**
     * 读取菜单权限配置文件
     * @return json
     */
    public function onAuth(string $appname){
        $module_config = PATH_APP.$appname.'/config/auth.php';
        $config = [];
        if(is_file($module_config)){
            $config = include $module_config;
        }
        return $config;  
    }

    /**
     * 应用配置信息
     * @return json
     */
    public static function onVer(string $miniapp){
        $module_config = PATH_APP.$miniapp.'/config/version.php';
        $config = [];
        if(is_file($module_config)){
            $config = include $module_config;
        }
        return $config;
    }
}