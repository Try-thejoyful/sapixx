<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * App management
 */
declare(strict_types=1);


namespace base\app\admin\controller;

use base\model\SystemApp;
use base\model\SystemApps;
use base\model\SystemConfig;
use think\facade\Db;
use util\Sql;
use util\Dir;
use Exception;

class App extends Common
{
    protected $method = ['sort' => 'post'];

    /**
     * App list
     * @access public
     */
    public function index()
    {
        $lock = $this->paramInt('lock');
        $condition = [];
        if($lock <= 1) {
            $condition[] = ['is_lock','=',$lock ? 1 : 0];
        }
        $keyword = $this->request->param('keyword/s');
        if(!empty($keyword)) {
            $condition[] = ['title','like','%'.$keyword.'%'];
        }
        $view['list']   = SystemApp::where($condition)->withCount('apps')->order('sort desc,id desc')->paginate($this->pages);
        $view['offapp'] = SystemApp::offApp(); //未安装的APP
        $view['breadcrumb'] = [['name' =>'Dashboard','icon' =>'window'],['name' =>'App store','url'=> (string)url('app/index')]];
        return view()->assign($view);
    }

    /**
     * Tenant apps
     */
    public function details()
    {
        $types = $this->paramInt('types');
        $id = $this->request->param('id/d', 0);
        $info = SystemApp::where(['id' => $id])->find();
        if(empty($info)) {
            $this->error('Installed app not found in the system', 'Notice');
        }
        $view['apps'] = SystemApps::where(['is_lock'=>$types,'app_id' => $id])->order('id desc')->select();
        $view['info'] = $info;
        $view['breadcrumb'] = [['name' =>'Dashboard','icon' =>'window'],['name' =>'App store','url'=> (string)url('app/index')],['name' =>'Tenant apps']];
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
                'is_cloud'   => $this->request->param('is_cloud/d', 0),
                'cloud_url'  => $this->request->param('cloud_url/s'),
                'cloud_id'   => $this->request->param('cloud_id/s'),
                'cloud_key'  => $this->request->param('cloud_key/s'),
                //编辑时表单的 appname 为 disabled 不会提交,必须给字符串默认值,否则 null 作为数组下标(PHP8.5弃用)
                'appname'    => $this->request->param('appname/s', ''),
                'title'      => $this->request->param('title/s'),
                'logo'       => $this->request->param('logo', ''),
                'about'      => $this->request->param('about'),
                'expire_day' => $this->request->param('expire_day/d'),
                'price'      => $this->request->param('price/f', 0),
                'qrcode'     => $this->request->param('qrcode/s'),
                'theme'      => $this->request->param('theme/a', []),
            ];
            $this->validate($data, $data['id'] ? 'App.edit' : 'App.install');
            if(isset(array_flip(FORBIDEN)[$data['appname']])) {
                return enjson(403, $data['appname'].'Creating this directory name is forbidden');
            }
            if($data['id']) {
                $is_update_app = SystemApp::where(['id' => $data['id']])->find();
                if(!$is_update_app) {
                    return enjson(403, 'Application not found');
                }
                if($is_update_app->is_cloud && empty($data['cloud_url'])) {
                    return enjson(403, 'Callback URL is required');
                }
                $data['is_cloud'] = $is_update_app->is_cloud;
            } else {
                if($data['is_cloud']) {
                    if(empty($data['cloud_url'])) {
                        return enjson(403, 'Callback URL is required');
                    }
                    $license = SystemConfig::configs('license');
                    if(empty($license['key']) || empty($license['cloudkey'])) {
                        return enjson(403, 'App secret or host secret is not set');
                    }
                    $data['appname'] = 'cloud';
                } else {
                    $is_create_app = SystemApp::where(['appname'=>strtolower($data['appname'])])->find();
                    if($is_create_app) {
                        return enjson(403, 'Installing the same app directory twice is forbidden');
                    }
                }
            }
            SystemApp::edit($data);
            return enjson(200, ['url' => (string)url('app/index')]);
        } else {
            $view['path'] = 'app';
            $info = SystemApp::where(['id' => $this->request->param('id/d')])->find();
            if (empty($info)) {
                $this->error('Application does not exist or was deleted');
            }
            if(isset(array_flip(SYSAPP)[$info->appname])) {
                $view['path'] = 'base/app';
            }
            $view['info']    = $info;
            $view['license'] = SystemConfig::configs('license');
            $view['breadcrumb'] = [['name' =>'Dashboard','icon' =>'window'],['name' =>'App store','url' => (string)url('app/index')],['name' =>'Edit app']];
            return view()->assign($view);
        }
    }

    /**
     * Locked
     * @param integer $id 用户ID
     */
    public function islock()
    {
        $result = SystemApp::where(['id' => $this->paramInt('id')])->find();
        if(!$result) {
            return enjson(404, 'Application does not exist or was deleted');
        }
        $data['id']      = $result->id;
        $data['is_lock'] = $result->is_lock ? 0 : 1;
        $rel = SystemApp::update($data);
        return enjson($rel ? 302 : 403);
    }

    /**
     * 卸载App
     * @access public
     * @return bool
     */
    public function delete()
    {
        $id     = $this->paramInt('id');
        $tenant = SystemApps::where(['app_id' => $id])->count();
        if($tenant) {
            return enjson(0, 'App already has data; disable it instead of deleting');
        }
        $result = SystemApp::where(['id' => $id])->find();
        if(!$result) {
            return enjson(404, 'Application does not exist or was deleted');
        }
        //云App卸载(如果云App超过1个以上,仅删除数据)
        if($result->is_cloud) {
            $cloud = SystemApp::where(['is_cloud' => 1])->count();
            if($cloud > 1) {
                SystemApp::destroy($id);
                return enjson(200);
            }
        }
        //卸载App的SQL文件
        $app_path = isset(array_flip(SYSAPP)[$result->appname]) ? PATH_SYSAPP : PATH_APP; //App路径
        $file = $app_path.$result->appname.DS.'package'.DS.'database'.DS.'uninstall.sql';
        if (file_exists($file)) {
            $array = Sql::sqlAarray($file, DB_PREFIX);
            foreach ($array as $sql) {
                Db::query($sql);
            }
        }
        //删除静态资源
        Dir::rmDirs(PATH_STATIC.DS.$result->appname.DS);
        //删除安装数据
        SystemApp::destroy($id);
        return enjson(200);
    }

    /**
     * 排序
     */
    public function sort()
    {
        $data = [
            'sort' => $this->request->param('sort/d'),
            'id'   => $this->request->param('id/d'),
        ];
        $this->validate($data, 'App.sort');
        SystemApp::update(['sort'=>$data['sort'],'id' => $data['id']]);
        return enjson(302);
    }

    /**
     * 切换App management
     * */
    public function manage()
    {
        $info = SystemApp::where(['id' => $this->paramInt('id')])->find();
        if(!$info) {
            return enjson(0, 'Managed application not found');
        }
        $config = $this->app->configs->version($info->appname);
        if(empty($config)) {
            return enjson(0, 'App configuration info is missing; reinstall');
        }
        if(!$config['is_admin']) {
            return enjson(0, 'This app has no independent admin center');
        }
        $this->app->admin->clearApp();        //清除App
        $this->app->admin->setApp(['appid' => $info->id,'appname' => $info->appname]); //切换App
        return enjson(204);
    }

    /**
     * @param $appname
     * @return \think\response\Json
     * 安装程序
     */
    public function install()
    {
        try {
            $appname  = $this->request->param('appname');
            if(empty($appname)) {
                return enjson(403, 'Installed application not found');
            }
            if(isset(array_flip(FORBIDEN)[$appname])) {
                return enjson(403, $appname.'Creating this directory name is forbidden');
            }
            $is_create_app = SystemApp::where(['appname' => strtolower($appname)])->find();
            if($is_create_app) {
                return enjson(403, 'Installing the same app directory twice is forbidden');
            }
            $app_path = (isset(array_flip(SYSAPP)[$appname]) ? PATH_SYSAPP : PATH_APP).$appname.DS; //App路径
            if(!is_dir($app_path)) {
                return enjson(403, 'Installed app path not found');
            }
            $param = $this->app->configs->version($appname);
            if(empty($param)) {
                return enjson(403, 'Application configuration info not found');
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
            $static_dir   = PATH_STATIC.$appname.DS;
            $private_dir  = PATH_STORAGE.DS.'install'.DS;
            $install_lock = 'app_'.$appname.'.lock';
            if (file_exists($private_dir.$install_lock)) {
                return enjson(0, 'Please delete [private/install/'.$install_lock.'] file lock');
            }
            $app = SystemApp::column('appname');
            if(in_array($appname, $app)) {
                return enjson(403, 'App is already installed');
            }
            //插入数据
            $data = [
                'appname'    => $appname,
                'title'      => $param['name'],
                'logo'       => DOMAIN.'static/'.$appname.'/logo.png',
                'about'      => $param['about']??'',
                'expire_day' => 7,
                'price'      => 0,
                'is_cloud'   => $appname == 'cloud' ? 1 : 0
            ];
            $this->validate($data, 'App.install');
            $install_sql = $app_path.'package'.DS.'database'.DS.'install.sql';
            if (file_exists($install_sql)) {
                //创建静态资源
                if(!Dir::mkdirs($static_dir)) {
                    return enjson(403, 'Failed to create static resource directory');
                }
                //复制资源到静态目录
                $static = $app_path.'package'.DS.'static';
                if (file_exists($static)) {
                    Dir::copyDirs($static, $static_dir);
                }
                //创建App锁
                @touch($private_dir.$install_lock);
                //执行安装
                $array = Sql::sqlAarray($install_sql, DB_PREFIX);
                foreach ($array as $sql) {
                    Db::query($sql);
                }
                SystemApp::edit($data);
                return enjson(200, 'AppInstalled successfully');
            } else {
                return enjson(403, 'Database script not found');
            }
        } catch (Exception $e) {
            return enjson(403, $e->getMessage());
        }
    }
}
