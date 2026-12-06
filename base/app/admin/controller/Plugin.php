<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * Plugin管理
 */
declare(strict_types=1);


namespace base\app\admin\controller;

use base\model\SystemApp;
use base\model\SystemPlugin;
use base\model\SystemPlugins;
use think\facade\Db;
use util\Sql;
use util\Ary;
use util\Dir;
use Exception;

class Plugin extends Common
{
    /**
     * Plugin列表
     * @access public
     */
    public function index()
    {
        $lock = $this->paramInt('lock');
        $view['list']   = SystemPlugin::withCount(['plugins'])->where(['is_lock' => $lock])->append(['bind_count'])->order('sort desc,id desc')->paginate($this->pages);
        $view['offapp'] = SystemPlugin::offPlugin();
        $view['breadcrumb'] = [['name' =>'Dashboard','icon' =>'window'],['name' =>'App plugins','url'=> (string)url('plugin/index')]];
        return view()->assign($view);
    }

    /**
     * PluginApp
     */
    public function details()
    {
        $id = $this->request->param('id/d', 0);
        $view['info'] = SystemPlugin::where(['id' => $id])->find();
        if(empty($view['info'])) {
            $this->error('Installed plugin not found in the system', 'Notice');
        }
        $view['applist']    = SystemApp::where(['is_lock' => 0])->whereIn('id', $view['info']->app_ids)->order('sort desc,id desc')->select();
        $view['apps']       = SystemPlugins::where(['plugin_id' => $id])->order('id desc')->paginate($this->pages);
        $view['breadcrumb'] = [['name' =>'Dashboard','icon' =>'window'],['name' =>'App plugins','url'=> (string)url('plugin/index')],['name' =>'Tenant apps']];
        return view()->assign($view);
    }

    /**
     * 编辑用户
     */
    public function edit()
    {
        if(IS_AJAX && IS_POST) {
            $data = [
                'id'         => $this->request->param('id/d', 0),
                //与 App 控制器同源:appname 缺省时给字符串,避免 null 作为数组下标(PHP8.5弃用)
                'appname'    => $this->request->param('appname/s', ''),
                'title'      => $this->request->param('title/s'),
                'logo'       => $this->request->param('logo', ''),
                'about'      => $this->request->param('about'),
                'price'      => $this->request->param('price/f', 0),
            ];
            $this->validate($data, 'App.plugin');
            if(isset(array_flip(FORBIDEN)[$data['appname']])) {
                return enjson(403, $data['appname'].'Plugin name is not allowed');
            }
            SystemPlugin::edit($data);
            return enjson(200, ['url' => (string)url('plugin/index')]);
        } else {
            $view['breadcrumb'] = [['name' =>'Dashboard','icon' =>'window'],['name' =>'App plugins','url' => (string)url('plugin/index')],['name' =>'Edit plugin']];
            $view['info'] = SystemPlugin::where(['id' => $this->request->param('id/d')])->find();
            if (empty($view['info'])) {
                $this->error('Plugin does not exist or was deleted');
            }
            return view()->assign($view);
        }
    }

    /**
     * Locked
     * @param integer $id 用户ID
     */
    public function islock()
    {
        $result = SystemPlugin::where(['id' => $this->paramInt('id')])->find();
        if (empty($result)) {
            return enjson(404, 'Plugin does not exist or was deleted');
        }
        $result->is_lock  = $result->is_lock == 1 ? 0 : 1;
        $result->save();
        return enjson(302);
    }

    /**
     * 卸载Plugin
     * @access public
     * @return bool
     */
    public function delete()
    {
        $id     = $this->paramInt('id');
        $tenant = SystemPlugins::where(['plugin_id' => $id])->count();
        if($tenant) {
            return enjson(0, 'Plugin already has data; disable it instead of deleting');
        }
        //卸载Plugin的SQL文件
        $result = SystemPlugin::where(['id' => $id])->find();
        if(!$result) {
            return enjson(404, 'Plugin does not exist or was deleted');
        }
        //删除数据库卸载脚本
        $file = PATH_PLUGIN.$result->appname.DS.'package'.DS.'database'.DS.'uninstall.sql';
        if (file_exists($file)) {
            $array = Sql::sqlAarray($file, DB_PREFIX);
            foreach ($array as $sql) {
                Db::query($sql);
            }
        }
        //删除静态资源
        Dir::rmDirs(PATH_STATIC.'plugin'.DS.$result->appname.DS);
        //删除安装数据
        SystemPlugin::destroy($id);
        return enjson(200);
    }

    /**
     * 排序
     */
    public function sort()
    {
        if(IS_POST) {
            $data = [
                'sort' => $this->request->param('sort/d'),
                'id'   => $this->request->param('id/d'),
            ];
            $this->validate($data, 'App.sort');
            SystemPlugin::update(['sort' => $data['sort'],'id' => $data['id']]);
            return enjson(302);
        }
    }

    /**
     * @param $dir
     * @return \think\response\Json
     * 安装程序
     */
    public function install()
    {
        try {
            $appname  = $this->request->param('appname');
            if(empty($appname)) {
                return enjson(0, 'Installed plugin not found');
            }
            if(isset(array_flip(FORBIDEN)[$appname])) {
                return enjson(403, $appname.'Installing plugins into system directories is forbidden');
            }
            $app_path = PATH_PLUGIN.$appname.DS; //Plugin路径
            if(!is_dir($app_path)) {
                return enjson(0, 'Installed plugin path not found');
            }
            $param = $this->app->configs->plugin($appname);
            if(empty($param)) {
                return enjson(0, 'Plugin configuration info not found');
            }
            //检测目录权限
            if (!Dir::isDirs(PATH_STORAGE)) {
                return enjson(0, 'Insufficient permission on private resource directory');
            }
            //静态资源路径
            if (!Dir::isDirs(PATH_STATIC)) {
                return enjson(0, 'Insufficient permission on static resource directory');
            }
            //路径与锁文件
            $static_dir   = PATH_STATIC.'plugin'.DS.$appname.DS;
            $private_dir  = PATH_STORAGE.DS.'install'.DS;
            $install_lock = 'plugin_'.$appname.'.lock';
            //检测是否安装
            if (file_exists($private_dir.$install_lock)) {
                return enjson(0, 'Please delete [private/install/'.$install_lock.'] file lock');
            }
            $app = SystemPlugin::column('appname');
            if(in_array($appname, $app)) {
                return enjson(0, 'Plugin is already installed');
            }
            //插入数据
            $data = [
                'appname'    => $appname,
                'title'      => $param['name'],
                'logo'       => DOMAIN.'static/plugin/'.$appname.'/logo.png',
                'about'      => $param['about']??'',
                'price'      => 0
            ];
            $this->validate($data, 'App.plugin');
            $install_sql = $app_path.'package'.DS.'database'.DS.'install.sql';
            if (file_exists($install_sql)) {
                //创建静态资源
                if(!Dir::mkdirs($static_dir)) {
                    return enjson(0, 'Failed to create static resource directory');
                }
                //复制资源到静态目录
                $static = $app_path.'package'.DS.'static';
                if (file_exists($static)) {
                    Dir::copyDirs($static, $static_dir);
                }
                //创建Plugin锁
                @touch($private_dir.$install_lock);
                //执行安装
                $array = Sql::sqlAarray($install_sql, DB_PREFIX);
                foreach ($array as $sql) {
                    Db::query($sql);
                }
                SystemPlugin::edit($data);
                return enjson(200, 'PluginInstalled successfully');
            } else {
                return enjson(0, 'Database script not found');
            }
        } catch (Exception $e) {
            return enjson(0, $e->getMessage());
        }
    }

    /**
     * 切换App management
     * */
    public function manage()
    {
        $info = SystemPlugin::where(['id' => $this->paramInt('id')])->field('appname')->find();
        if(empty($info)) {
            abort(403, 'Installed plugin not found');
        }
        return redirect(plugurl($info->appname.'/admin/index'));
    }

    /**
     * 解除App于Plugin的绑定
     * */
    public function delBind()
    {
        $app_id    = $this->request->param('app_id/d');
        $plugin_id = $this->request->param('plugin_id/d');
        if(empty($app_id) || empty($plugin_id)) {
            return enjson(403, 'No product selected');
        }
        $info = SystemPlugin::where(['id' => $plugin_id])->field('id,app_ids')->find();
        if(empty($info)) {
            return enjson(403, 'Installed plugin not found');
        }
        $info->app_ids = implode(',', Ary::reform_keys(Ary::array_values_unset($app_id, Ary::array_int($info->app_ids, true))));
        $info->save();
        return enjson(200);

    }
    /**
    * 选择弹窗(SKU)
    */
    public function selectApp()
    {
        if(IS_POST) {
            $ids = $this->request->param('ids/d');
            $id  = $this->request->param('id/d');
            if(empty($ids) || empty($id)) {
                return enjson(403, 'No product selected');
            }
            $info = SystemPlugin::where(['id' => $id])->field('id,app_ids')->find();
            if(empty($info)) {
                return enjson(403, 'Installed plugin not found');
            }
            $info->app_ids = implode(',', Ary::reform_keys(array_unique(array_merge([$ids], Ary::array_int($info->app_ids, true)))));
            $info->save();
            return enjson(200);
        } else {
            $condition[] = ['is_lock','=',0];
            //关键词搜索
            $keyword  = $this->request->param('keyword/s');
            if(!empty($keyword)) {
                $condition[] = ['title','like','%'.$keyword.'%'];
            }
            //排除以绑定App
            $id  = $this->request->param('id/d');
            $plugin = SystemPlugin::where(['id' => $id])->field('app_ids')->find();
            $app_ids = $plugin ? Ary::array_int($plugin->app_ids, true) : [];

            //App list
            $view['list'] = SystemApp::where($condition)->whereNotIn('id', $app_ids)->order('sort desc,id desc')->paginate($this->pages);
            return view()->assign($view);
        }
    }
}
