<?php


namespace app\goodpay\controller;


use app\common\controller\Manage;
use app\common\model\Member;
use app\goodpay\model\GoodpayAdvert;

class Advert extends Manage{
    /**
     * 广告管理
     * @return void
     */
    public function index(){
        $info = GoodpayAdvert::where(['member_miniapp_id' => $this->member_miniapp_id,'member_id' => $this->user['id']])->find();
        if(request()->isAjax()){
            $url = $this->request->param('url/s');
            if(empty($url)){
                return enjson(0,'广告网址必须填写');
            }
            if(empty($info)){
                $info                    = new GoodpayAdvert;
                $info->create_time       = time();
                $info->member_id         =  $this->user['id'];
                $info->member_miniapp_id = $this->member_miniapp_id;
            }
            $info->url = $url;
            $info->save();
            return enjson(200, '操作成功');
        }else{
            if(!$this->user['parent_id']){
                $view['lists'] = GoodpayAdvert::where(['member_miniapp_id' => $this->member_miniapp_id])
                    ->whereIn('member_id',Member::where(['bind_member_miniapp_id' => $this->member_miniapp_id,'parent_id' => $this->user['id']])->column('id'))->paginate(20);
            }else{
                $view['info'] = $info;
            }
            return view()->assign($view);
        }
    }

    public function edit(){
        $id = $this->request->param('id/d');
        $member_id = $this->request->param('member_id/d');
        $info = GoodpayAdvert::where(['id' => $id])->find();
        if(request()->isAjax()){
            $url = $this->request->param('url/s');
            if(empty($url)){
                return enjson(0,'广告网址必须填写');
            }
            if(empty($info)){
                if(empty($member_id)){
                    return enjson(0,'用户必须填写');
                }
                $info = GoodpayAdvert::where(['member_miniapp_id' => $this->member_miniapp_id,'member_id' => $member_id])->find();
                if(empty($info)){
                    $info                    = new GoodpayAdvert;
                    $info->create_time       = time();
                    $info->member_id         = $member_id;
                    $info->member_miniapp_id = $this->member_miniapp_id;
                }
            }
            $info->url = $url;
            $info->save();
            return enjson(200,'操作成功',['url'=>url('goodpay/advert/index')]);
        }else{
            $view['info'] = $info;
            $view['list'] = Member::where(['bind_member_miniapp_id' => $this->member_miniapp_id,'parent_id' => $this->user['id']])->select();
            return view()->assign($view);
        }
    }
    public function delete(){
       $id = $this->request->param('id/d');
       $result = GoodpayAdvert::destroy($id);
       if($result){
           return enjson(200,'删除成功');
       }else{
           return enjson(200,'删除失败');
       }
    }
}