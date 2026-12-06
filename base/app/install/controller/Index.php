<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 平台安装器
 */
declare(strict_types=1);


namespace base\app\install\controller;

use base\BaseController;
use think\facade\Session;
use think\facade\Request;
use util\Sql;

class Index extends BaseController
{
    // 初始化
    protected function initialize()
    {
        if (file_exists(PATH_STORAGE.DS."install.lock")) {
            header('HTTP/1.1 301 Moved Permanently');
            header('Location:'.Request::domain());
            exit('Delete install.lock before running the SAPI++ installer!');
        }
    }

    /*
    * 默认Home
    */
    public function index($i = '')
    {
        $view['version']   = version_compare(PHP_VERSION, '8.5.12', '>=') ? 'check-lg' : 'x-lg';
        $view['pdo']       = extension_loaded('pdo') ? 'check-lg' : 'x-lg';
        $view['pdo_mysql'] = extension_loaded('pdo_mysql') ? 'check-lg' : 'x-lg';
        $view['gd']        = extension_loaded('gd') ? 'check-lg' : 'x-lg';
        $view['dom']       = extension_loaded('dom') ? 'check-lg' : 'x-lg';
        $view['fileinfo']  = extension_loaded('fileinfo') ? 'check-lg' : 'x-lg';
        $view['sodium']    = extension_loaded('sodium') ? 'check-lg' : 'x-lg';
        $view['gmp']       = extension_loaded('gmp') ? 'check-lg' : 'x-lg';
        $view['bcmath']    = extension_loaded('bcmath') ? 'check-lg' : 'x-lg';
        $view['config']    = is_writable(PATH_TOOT.'config') ? 'check-lg' : 'x-lg';
        $view['private']   = is_writable(PATH_STORAGE) ? 'check-lg' : 'x-lg';
        $view['runtime']   = is_writable(PATH_RUNTIME) ? 'check-lg' : 'x-lg';
        $view['res']       = is_writable(PATH_RES) ? 'check-lg' : 'x-lg';
        $view['static']    = is_writable(PATH_STATIC) ? 'check-lg' : 'x-lg';
        $view['curl_init'] = function_exists('curl_init') ? 'check-lg' : 'x-lg';
        $view['env']       = (file_exists(PATH_TOOT.'.env') && is_writable(PATH_TOOT.'.env')) ? 'check-lg' : 'x-lg';
        if($i == 'success' && Session::has('step1')) {
            Session::delete('step1');
            if(in_array('x-lg', $view)) {
                return redirect((string)url('index/index'));
            }
            Session::set('step2', 'step2');
            return view('/db');
        } else {
            if($i && !Session::has('step1')) {
                return redirect((string)url('index/index'));
            } else {
                Session::set('step1', 'step1');
                return view('/index')->assign($view);
            }
        }
    }

    /*
    * 默认Home
    */
    public function install()
    {
        if(IS_POST && Session::has('step2')) {
            $param = $this->param;
            $this->validate($param, 'Install.db');
            try {
                //检查SQL文件是否存在
                $install_sql = PATH_SYSAPP.'install'.DS.'data'.DS.'install.sql';
                $sql = file_get_contents($install_sql);
                if (!$sql) {
                    return enjson(0, 'Cannot open database file');
                }
                //url数据库
                $link = @new \mysqli("{$param['DB_HOST']}:{$param['DB_PORT']}", $param['DB_USER'], $param['DB_PWD']);
                if (!is_null($link->connect_error)) {
                    return enjson(0, 'Invalid input; link failed');
                }
                $link->query("SET NAMES'utf8'");
                $link->server_info > 5.5 or enjson(0, 'Please upgrade MySQL to 5.5 or later');
                // 创建数据库并选中
                if(!$link->select_db($param['DB_NAME'])) {
                    $create_sql = 'CREATE DATABASE IF NOT EXISTS '.$param['DB_NAME'].' DEFAULT CHARACTER SET utf8mb4;';
                    $link->query($create_sql) or enjson(0, 'Failed to create database');
                }
                $link->select_db($param['DB_NAME']);
                $param['DB_PREFIX'] = 'ai_';
                if(!write_config($param) && !write_database($param)) {
                    return enjson(0, 'Failed to write configuration file');
                }
                //开始安装
                $array = Sql::sqlAarray($install_sql, DB_PREFIX);
                foreach ($array as $sql) {
                    if (!empty($sql)) {
                        $link->query($sql);
                    }
                }
                $link->close();
                @touch(PATH_STORAGE.DS.'install.lock');
                return enjson(302, ['url' => Request::domain()]);
            } catch (\Exception $e) {
                return enjson(0, $e->getMessage());
            }
        } else {
            return enjson(0, 'SAPI++ installer path is invalid');
        }
    }
}
