<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @api 企业名片
 */
namespace app\workstar\api\v1;
use app\common\Api;
use app\workstar\model\WorkstarCompany;
use app\workstar\model\WorkstarEngineer;

class Company extends Api{

     /**
     * 获取问题
     **/
    public function index(){
        app('api')->apiSign();
        $rel = WorkstarCompany::app()->field('title,logo,phone,address,longitude,latitude,content')->find();
        if($rel){
            $rel->content = strip_tags(str_replace('<img', '<img class="img"',app('util')->htmlDecode($rel->content)),"<b><strong><img><br><p><u><em><span>");
        }
        return enjson(empty($rel)?204:200,$rel);
    }

     /**
     * 工程师名片
     **/
    public function engineer(){
        $param = $this->request->only(['page' => '','keyword' => '']);
        app('api')->apiSign($param);
        $rel = WorkstarEngineer::with(['user' => function($query) {
            $query->field('id,phone_uid,face,nickname')->hidden(['id']);
        }])->app()->withSearch(['title'],['title' => $param['keyword']])->where(['level' => 0])->hidden(['member_miniapp_id'])->append(['leveltext'])->page($this->page,6)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }
}