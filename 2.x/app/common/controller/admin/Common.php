<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 后台公共调用模块
 */
namespace app\common\controller\admin;
use app\common\Admin;
use app\common\model\SystemMember;
use app\common\model\SystemUser;
use app\common\model\SystemMiniapp;

class Common extends Admin{

    /**
     * 查找所有会员列表
     */
    public function selectMember(string $keyword = '',string $callbacks = 'member_id'){
        $condition['is_lock']      = 0;
        $condition['parent_id']    = 0;
        if(!empty($keyword)){
            $condition['phone_id'] = $keyword;
        }
        $view['list']      = SystemMember::where($condition)->order('id desc')->paginate($this->pages);
        $view['callbacks'] = $callbacks;
        $view['keyword']   = $keyword;
        $view['close']     = $this->request->param('close/d',0);
        return view('/common/select_member')->assign($view);   
    }    

    /**
     * 查找所有前台用户
     * @return void
     */
    public function selectUser(string $keyword = '',string $callbacks = 'uid'){
        $view['id']  = $this->request->param('id');
        $condition[] = ['member_miniapp_id','=',$view['id']];
        if(!empty($keyword)){
            $condition[] = ['nickname','like','%'.$keyword.'%'];
        }
        $view['list'] = SystemUser::where($condition)->order('id desc')->paginate($this->pages);
        $view['callbacks'] = $callbacks;
        $view['keyword']   = $keyword;
        $view['close']     = $this->request->param('close/d',0);
        return view('/common/select_user')->assign($view);
    }


    /**
     * 用户列表
     */
    public function selectMiniapp(string $keyword = '',string $callbacks = 'miniapp_id'){
        $condition = [];
        if(!empty($keyword)){
            $condition['phone_id'] = $keyword;
        }
        $view['list']    = SystemMiniapp::where($condition)->order('id desc')->paginate($this->pages);
        $view['callbacks'] = $callbacks;
        $view['keyword']   = $keyword;
        $view['close']     = $this->request->param('close/d',0);
        return view('/common/select_miniapp')->assign($view);   
    } 

    /**
     * 后台上传
     */
    public function selectFiles(){
        if(IS_POST){
            return json($this->app->upload->start());;
        }else{
            $this->app->upload->resource(false);
            return view('/common/select_files'); 
        }
    }     
}