<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 公共模块
 */
namespace app\workstar\controller;

use app\workstar\model\WorkstarGuest;
use app\workstar\model\WorkstarProduct;
use base\TenantController;

class Common extends TenantController{

    protected $method = ['selectGuest' => 'post'];

    //经纬度
    public function lbs(){
        $view['lbs'] = config('config.qqlbs');
        return view('/lbs')->assign($view);
    }

    //客户
    public function selectGuest(){
        $keyword = $this->request->param('keyword/s');
        $list = WorkstarGuest::apps()->withSearch(['title'],['title' => $keyword])->where(['is_del' => 0])->with('user')->field(['id','title','address','liaison','telphone','uid'])->limit(10)->select();
        return enjson(200,$list->toArray());
    }

    //产品
    public function selectProduct(){
        $keyword = $this->request->param('keyword/s');
        $list = WorkstarProduct::apps()->withSearch(['title'],['title' => $keyword])->where(['is_lock' => 0])->limit(10)->select();
        return enjson(200,$list->toArray());
    }    
}