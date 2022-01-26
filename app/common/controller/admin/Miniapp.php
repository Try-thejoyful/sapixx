<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 应用管理
 */
namespace app\common\controller\admin;
use app\common\model\SystemMiniapp;
use app\common\model\SystemMemberMiniapp;
use think\facade\Db;
use Exception;

class Miniapp extends Common{

    /**
     * 应用列表
     * @access public
     */
    public function index(){
        $view['list'] = SystemMiniapp::order('sort asc,id desc')->paginate($this->pages);
        $install_app  = app('util')->array_remove_empty(array_diff(app('util')->getDir(PATH_APP,['common']),SystemMiniapp::column('miniapp_dir'))); //返回差集
        $app = [];
        foreach ($install_app as $key => $value) {
            if(!empty(event('Ver',$value)[0])){
                $app[$key] = event('Ver',$value)[0];
                $app[$key]['miniapp_dir'] = $value;
            }
        }
        $view['diff'] = $app;
        return view()->assign($view);
    }

    /**
     * @param $dir
     * @return \think\response\Json
     * 安装程序
     */
    public function install(){
        try {
            $dir = $this->request->param('dir');
            if(empty($dir) || !file_exists(PATH_APP.$dir)){
                return enjson(0,'未找到安装应用');
            }
            $param = event('Ver',$dir)[0] ?? [];
            if(empty($param)){
                return enjson(0,'未找到应用配置信息');
            }
            $app = SystemMiniapp::column('miniapp_dir');
            if(in_array($dir,$app)){
                return enjson(0,'应用已安装,禁止重复安装');
            }
            //插入一条数据
            $data = [
                'types'         => $param['types'],
                'title'         => $param['name'],
                'version'       => $param['version'],
                'is_manage'     => $param['is_manage'] ?? 0,
                'is_wechat_pay' => $param['is_wechat_pay'],
                'is_alipay_pay' => $param['is_alipay_pay'],
                'is_openapp'    => $param['is_openapp'],
                'describe'      => $param['describe'],
                'content'       => $param['describe'],
                'price'         => [],
                'miniapp_dir'   => $dir,
                'is_diyapp'     => 0,
                'expire_day'    => 0,
                'sell_price'    => 0,
                'market_price'  => 0,
                'template_id'   => 0,
                'style_pic'     => []
            ];
            $this->validate($data,'miniapp.add');
            $file = PATH_APP.$dir.'/install.sql';
            if (file_exists($file)) {
                $array = app('util')->sqlAarray($file,DB_PREFIX);
                foreach ($array as $sql) {
                    Db::query($sql);
                }
                SystemMiniapp::edit($data);
                return enjson(200,'应用安装成功');
            }else{
                return enjson(0,'未找到数据库脚本');
            }
        } catch (Exception $e) {
            return enjson(0,$e->getMessage());
        }
    }

    /**
     * 切换应用管理
     * */
    public function manage(){
        $info = SystemMiniapp::where(['id' => $this->request->param('id/d')])->find();
        if(!$info){
            return enjson(0,'未找到管理的应用');
        }
        if($info->is_manage == 0){
            return enjson(0,'当前应用没有独立管理中心');
        }
        app('admin')->clearWeapp();
        app('admin')->setWeapp($info->toArray());
        return enjson(200,'切换常规',['url'=>(string)url('system/admin.index/index')]);
    }

    /**
     * 编辑用户
     */
    public function edit(){
        if(IS_AJAX){
            $data = [
                'id'            => $this->request->param('id/d',0),
                'types'         => $this->request->param('types/s'),
                'title'         => $this->request->param('title/s'),
                'style_pic'     => $this->request->param('imgs/a'),
                'version'       => $this->request->param('version/s'),
                'expire_day'    => $this->request->param('expire_day/d'),
                'name'          => $this->request->param('name/a'),
                'month'         => $this->request->param('month/a'),
                'price'         => $this->request->param('price/a'),
                'is_diyapp'     => $this->request->param('is_diyapp/d',0),
                'is_wechat_pay' => $this->request->param('is_wechat_pay/d',0),
                'is_alipay_pay' => $this->request->param('is_alipay_pay/d',0),
                'miniapp_dir'   => $this->request->param('miniapp_dir/s'),
                'is_openapp'    => $this->request->param('is_openapp/d'),
                'template_id'   => $this->request->param('template_id/d'),
                'describe'      => $this->request->param('describe/s'),
                'content'       => $this->request->param('content/s')
            ];
            $this->validate($data,'miniapp.edit');
            $data['miniapp_dir'] = strtolower($data['miniapp_dir']);
            //处理商品属性
            if (!empty($data['month']) && !empty($data['month'])) {
                $ary = [];
                foreach ($data['month'] as $key => $value) {
                    $ary[intval($value)] = [
                        'name'  => $data['name'][$key] ?? 0,
                        'price' => $data['price'][$key] ?? 0
                    ];
                }
                $price = array_filter($ary);
                $data['price'] = $price ?? [];
            }
            unset($data['name']);
            unset($data['month']);
            $result  = SystemMiniapp::edit($data);
            return enjson($result?200:0,['url' => (string)url('system/admin.miniapp/index')]);
        }else{
            $view['info'] = SystemMiniapp::where(['id' => $this->request->param('id/d')])->find();
            $view['breadcrumb'] = [['name' =>'应用管理','url' => (string)url('system/admin.miniapp/index')],['name' =>'应用管理']];
            return view()->assign($view);
        }
    }
    
    /**
     * 锁定
     * @param integer $id 用户ID
     */
    public function islock(int $id){
        return enjson(SystemMiniapp::locks($id)?200:0);
    }

    /**
     * [删除]
     * @access public
     * @return bool
     */
    public function delete(int $id){
        $member = SystemMemberMiniapp::where(['miniapp_id' => $id])->count();
        if($member){
            return enjson(0,'当前应用已产生数据,禁止删除,请禁用');
        }
        $result = SystemMiniapp::destroy($id);
        return enjson($result?200:0);
    }

    /**
     * 排序
     */
    public function sort(){
        if(IS_POST){
            $data = [
                'sort' => $this->request->param('sort/d'),
                'id'   => $this->request->param('id/d'),
            ];
            $this->validate($data,'Miniapp.sort');
            $result = SystemMiniapp::update(['sort'=>$data['sort'],'id' => $data['id']]);
            return enjson($result?200:0);
        }
    }
}