<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 应用管理
 */
namespace app\common\controller\admin;
use app\common\event\Admin;
use app\common\model\SystemMember;
use app\common\model\SystemMiniapp;
use app\common\model\SystemAgent;
use think\facade\Validate;
use util\Util;

class Agent extends Common{

     /**
     * 代理列表
     * @access public
     * @return bool
     */
    public function index(){
        $view['list'] = SystemAgent::order('id desc')->paginate($this->pages);
        return view()->assign($view);
    }   

    /**
     * 绑定应用
     */
    public function bindapp(){ 
        $agent = SystemAgent::where(['id' => $this->request->param('id/d')])->field('ids,title')->find();
        $view['list'] = SystemMiniapp::whereIN('id',$agent->ids)->order('id desc')->paginate($this->pages);
        $view['breadcrumb'] = [['name'=>'平台管理'],['name' => '代理级别','url' => (string)url('admin.agent/index')],['name' => $agent->title]];
        return view()->assign($view); 
    }

    /**
     * 绑定应用
     */
    public function bind(int $agent_id){
        if(IS_POST){
            $ids = ids($this->request->param('ids'),true);
            if(empty($ids)){
                return enjson(0,'请选择要绑定的应用');
            }
            SystemAgent::editIds($agent_id,$ids);
            return enjson(200);
        }else{
            $agent = SystemAgent::where(['id' => $agent_id])->field('ids')->find();
            $view['list'] = SystemMiniapp::where(['is_lock'=>0,'is_diyapp'=>0])->whereNotIn('id', $agent->ids?:[])->order('id desc')->paginate($this->pages);
            return view()->assign($view);
        }
    } 

    /**
     * 绑定绑定应用
     */
    public function remove(int $agent_id,int $id){
        $info = SystemAgent::where(['id' => $agent_id])->find();
        if($info){
            $info->ids =  array_values(ids(Util::array_values_unset($id,Util::unique_array($info->ids)),true));
            $info->save();
        }
        return enjson(200);
    } 

    /**
     * 添加和编辑
     */
    public function edit(){
        if(IS_AJAX){
            $data = [
                'id'          => $this->request->param('id/d',0),
                'title'       => $this->request->param('title/s'),
                'money'       => $this->request->param('money/f'),
                'price'       => $this->request->param('price/f'),
                'money_app'   => $this->request->param('money_app/d'),
                'renew_money' => $this->request->param('renew_money/f'),
                'renew_price' => $this->request->param('renew_price/f'),
                'renew_app'   => $this->request->param('renew_app/d'),
                'discount'    => $this->request->param('discount/d'),
            ];
            $this->validate($data,'admin.agent');
            if($data['id'] == 0){
                $data['ids'] = [];
                $result  = SystemAgent::create($data);
            }else{
                $result  = SystemAgent::update($data);
            }
            return enjson($result?200:403);
        }else{
            $view['info'] = SystemAgent::where(['id' => $this->request->param('id/d')])->find();
            return view()->assign($view);
        }
    }

    /**
     * 锁定授权
     * @param integer $id 用户ID
     */
    public function isReg(int $id){
        $result = SystemAgent::where(['id' => $id])->find();
        $result->is_reg = $result->is_reg ? 0 : 1;
        $result->save();
        return enjson(200);
    }

    /**
     * [删除]
     * @access public
     * @return bool
     */
    public function delete(int $id){
        $result = SystemMember::where(['agent_id' => $id])->find();
        if($result){
            return enjson(403,'已有代理客户,禁止删除,建议禁用');
        }
        return enjson(SystemAgent::destroy($id)?200:0);
    }
}