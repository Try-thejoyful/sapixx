<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 官网首页
 */
namespace app\system\controller\home;
use app\common\controller\Home;
use app\common\model\Miniapp;

class Index extends Home{

    /**
     * 首页
     * @return void
     */
    public function index(){
        $view['list']  = Miniapp::where(['is_lock' => 0])->order('id desc')->paginate(9);
        return view('home/index')->assign($view);
    }

    /**
     * 应用详情
     * @return void
     */
    public function review(int $id){
        $view['info']  = Miniapp::where(['id' => $id,'is_lock' => 0])->find();
        if(!$view['info']){
            return $this->error("404 NOT FOUND");
        }
        $style_pic = empty($view['info']['style_pic']) ? [] :json_decode($view['info']['style_pic'],true);
        $view['style_pic'] =  array_values_unset($view['info']['view_pic'],$style_pic);
        return view('home/review')->assign($view);
    }
}