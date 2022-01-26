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
use app\common\model\SystemMemberMiniapp;
use app\common\model\SystemUser;
use app\common\model\SystemMemberBill;
use think\facade\Validate;

class Actapp extends Common{

     /**
     * 授权管理
     * @access public
     * @return bool
     */
    public function index(){
        $types      = $this->request->param('types/d',0);
        $miniapp_id = $this->request->param('miniapp_id/d',0);
        $keyword    = $this->request->param('keyword/s');
        $condition   = [];
        $condition[] = ['is_lock','=',$types];
        if(!empty($keyword)){
            $data['keyword'] = $keyword;
            $is_mobile = Validate::rule('keyword','mobile')->check($data);
            if($is_mobile){
                $member = SystemMember::where(['phone_id' => $keyword])->field('id')->find();
                $condition[] = ['member_id','=',$member ? $member->id : 0];
            }else{
                $condition[] = ['appname','like','%'.$keyword.'%'];
            }
        }
        if($miniapp_id){
            $condition[] = ['miniapp_id','=',$miniapp_id];  
        }
        $list = SystemMemberMiniapp::where($condition)->order('id desc')->paginate($this->pages);
        $list->filter(function($value){
            $value->head_img = $value->head_img ?: "/static/{$value->miniapp->miniapp_dir}/logo.png";
            return $value;
        });
        $view['list']               = $list;
        $view['miniapp_num']        = SystemMiniapp ::where(['is_lock' => 0])->count();
        $view['member_miniapp_num'] = SystemMemberMiniapp ::where(['is_lock' => 0])->count();
        $view['money']              = SystemMember::sum('money');
        $view['consume']            = SystemMemberBill::where('money','<',0)->sum('money');
        $view['types']              = $types;
        $view['miniapp_id']         = $miniapp_id;
        $view['keyword']            = $keyword;
        return view()->assign($view);
    }   

     /**
     * 添加授权
     * @access public
     */
    public function add(){
        if(IS_AJAX){
            $param = [
                'member_id'  => $this->request->param('member_id/d'),
                'miniapp_id' => $this->request->param('miniapp_id/d'),
                'appname'    => $this->request->param('appname/s'),
                'start_time' => $this->request->param('start_time/s'),
                'end_time'   => $this->request->param('end_time/s'),
            ];
            $this->validate($param,'miniapp.actAdd');
            //新增购买列表
            $miniapp  = SystemMiniapp::where(['id' => $param['miniapp_id']])->field('id,version')->find();
            if(!$miniapp){
                return enjson(0,'未找到应用');
            }
            $data['appname']     = $param['appname'];
            $data['member_id']   = $param['member_id'];
            $data['miniapp_id']  = $miniapp->id;
            $data['version']     = $miniapp->version;
            $data['start_time']  = strtotime($param['start_time']);
            $data['end_time']    = strtotime($param['end_time']);
            $result = SystemMemberMiniapp::create($data);
            return enjson($result?200:0);
        }else{
            return view();
        }
    }   

    /**
     * 编辑授权
     */
    public function edit(){
        if(IS_AJAX){
            $data = [
                'id'           => $this->request->param('id/d'),
                'uid'          => $this->request->param('uid/d'),
                'start_time'   => $this->request->param('start_time/s'),
                'end_time'     => $this->request->param('end_time/s'),
                'appname'      => $this->request->param('appname/s'),
                'navbar_color' => $this->request->param('navbar_color/s'),
                'navbar_style' => $this->request->param('navbar_style/s'),
            ];
            $this->validate($data,'miniapp.actEdit');
            $data['start_time']  = strtotime($data['start_time']);
            $data['end_time']    = strtotime($data['end_time']);
            $result  = SystemMemberMiniapp::where(['id'=>$data['id']])->update($data);
            if(!$result){
                return enjson(0);
            }else{
                return enjson(200,'成功');
            }
        }else{
            $view['info'] = SystemMemberMiniapp::where(['id' => $this->request->param('id/d')])->find();
            if(empty($view['info'])){
                exitjson(404,"页面不存在");
            }
            $view['user']    = SystemUser::where(['id' => $view['info']->uid])->find();
            $view['miniapp'] = SystemMiniapp::where(['id' => $view['info']->miniapp_id])->find();
            return view()->assign($view);
        }
    }

    
    /**
     * 锁定授权
     * @param integer $id 用户ID
     */
    public function islock(int $id){
        $result = SystemMemberMiniapp::lock($id);
        if($result){
            return enjson(200);
        }
        return enjson(0,'解锁失败,请先解除用户锁定。');
    }
}