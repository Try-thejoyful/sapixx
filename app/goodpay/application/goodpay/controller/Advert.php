<?php


namespace app\goodpay\controller;


use app\common\controller\Manage;
use app\goodpay\model\GoodpayAdvert;

class Advert extends Manage{
    /**
     * 广告管理
     * @return void
     */
    public function index(){
        $info = GoodpayAdvert::where(['member_miniapp_id' => $this->member_miniapp_id])->find();
        if(request()->isAjax()){
            $url = $this->request->param('url/s');
            if(empty($url)){
                return enjson(0,'广告网址必须填写');
            }
            if(empty($info)){
                $info = new GoodpayAdvert;
                $info->create_time = time();
                $info->member_miniapp_id = $this->member_miniapp_id;
            }
            $info->url = $url;
            $info->save();
            return enjson(200,'操作成功');
        }else{
            $view['info'] = $info;
            return view()->assign($view);
        }
    }

}