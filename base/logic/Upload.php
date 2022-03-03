<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 文件管理
 */
namespace base\logic;

use think\facade\Filesystem;
use think\facade\View;
use think\exception\ValidateException;
use think\Request;
use util\Dir;

class Upload {

    protected $rootpath;
    protected $config;

    public function __construct(Request $request) {
        $this->request = $request;
        $this->config  = Filesystem::getConfig();
    }

    /**
     * 文件上传
     * @param string $disk
     * @return void
     */
    public function start($disk = 'public'){
        //储存方式配置读取
        $uploadDriver = $this->config['default'];
        if($disk == 'local' || $uploadDriver == 'local'){
            $uploadDriver = 'local';
        }
        $uploadConfig = $this->config['disks'][$uploadDriver];
        $url = $uploadConfig['url']??'';
        try {
            //上传验证
            $files = $this->request->file('file');
            validate(['file' => ['fileSize' => $this->config['filesize']*1024*1024,'fileExt'  => $this->config['fileext'],'fileMime' => $this->config['filemime']]])->check(['file' => $files]);
            //存储桶
            $appname = $this->request->apps?'tenant/'.$this->request->apps->app->appname:'storage';
            $apps_id = $this->request->apps?'/'.strtolower(en_invite_code($this->request->apps->id)):'';
            $storage = $appname.$apps_id;
            $result = Filesystem::disk($uploadDriver)->putFile($storage,$files);
            $httpurl  = $url.'/'.str_replace('\\','/',$result);
            return exitjson(200,'',$httpurl);
        }catch (ValidateException $e) {
            return exitjson(403,$e->getError());
        } catch (\Exception $e) {
            return exitjson(403,$e->getMessage());
        }
    }

    /**
     * 读取目录文件
     * @param  [string] $path     [默认访问目录]
     * @param  [string] $is_tpl   [是否模板目录]
     * @return [string] $dir_path [根目录]
     */
    public function resource($user_storage = ''){
        //返回常用参数
        $view['tab']       = $this->request->param('tab/d',0);
        $view['close']     = $this->request->param('close/d',0);
        $view['callbacks'] = $this->request->param('callbacks/s','setImg');
        $view['tab']       = $this->request->param('tab/d',0);
        //根目录限制
        $root_path  = $user_storage?PATH_RES.$user_storage.DS:PATH_RES;
        //目录信息读取与安全处理
        $path = $this->request->param('path/s','/');  //访问的目录
        $folder_info = self::accessPath($path,$root_path);
        if(!Dir::isDirs($folder_info['folder_path'])){
            $view['files'] = ['path'=>[],'folder'=>[],'file' =>[]];
            View::assign($view);
            return;   //没有权限直接返回
        } 
        $file_list['path']     = $folder_info['folder_back'];
        $file_list['folder']   = [];
        $file_list['file']     = [];
        //外网访问根域名
        $httpurl     = $this->config['disks']['public']['url'].'/'.str_replace('\\','/',substr($folder_info['folder_path'],strlen(PATH_RES)));
        //目录参数上一级
        $folder_path = str_replace('\\','/',substr($folder_info['folder_path'],strlen($root_path)));
        $file_info = scandir($folder_info['folder_path']);
        foreach ($file_info as $key => $value) {
            if(is_dir($folder_info['folder_path'].'/'.$value)){
                if ($value != "." && $value != ".."){
                    $file_list['folder'][] = ['name' => $value,'path' => $folder_path.$value]; 
                }
            }else{
                $file_list['file'][] = ['url' => $httpurl.$value,'name' => $value,'ext' => Dir::getExt($value)];
            }
        }
        krsort($file_list['file']);
        krsort($file_list['folder']);
        if(!empty($folder_info['folder_back'])){
            array_pop($folder_info['folder_back']);
            array_unshift($file_list['folder'],['name' => '返回上级','path' =>  implode('/',$folder_info['folder_back'])]);
        }
        $view['files'] = $file_list;
        //返回目录面包屑
        $user_controller = empty($user_storage)?'admin':'tenant';
        $breadcrumb[] = ['name' =>'本地服务器','url' => (string)url($user_controller.'.common/selectFiles',['tab' => $view['tab'],'close' =>$view['close'],'callbacks' => $view['callbacks']])];
        $breadcrumb_param = '';
        foreach ($file_list['path'] as $value) {
            $breadcrumb_param .= '/'.$value;
            $breadcrumb[] = ['name' =>$value,'url' => (string)url($user_controller.'.common/selectFiles',['path' => $breadcrumb_param,'tab' => $view['tab'],'close' =>$view['close'],'callbacks' => $view['callbacks']])];
        }
        $view['breadcrumb']  = $breadcrumb;
        View::assign($view);
        return $file_list;
    }   

    /**
     * 处理访问路径参数
     * @param  [type]  $path [当前访问路径]
     * @return array         [上一级目录或当前目录]
     */
    private function accessPath($path = null,$root_path = PATH_RES){
        $folder_path['folder_back'] = [];
        if($path){
            $path = str_replace('..','',str_replace('../','',str_replace('\\','/',$path)));
            $now_path = realpath($root_path.$path);
            if(Dir::isDirs($now_path)){
                $back_path  = substr($now_path,strlen($root_path));
                $folder_ary = $back_path ? explode('\\',$back_path) : [];
                $folder_path['folder_back'] = $folder_ary;
                $folder_path['folder_path'] = $now_path.DS;
            }else{
                $folder_path['folder_path'] = $root_path;
            }
            return $folder_path;
        }
        $folder_path['folder_path'] = $root_path;
        return $folder_path;
    }
}