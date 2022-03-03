<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @api  知识库
 */
namespace app\workstar\api\v1;
use app\common\Api;
use app\workstar\model\WorkstarAsk;
use app\workstar\model\WorkstarAskCate;

class Ask extends Api{

     /**
     * 获取问题
     **/
    public function index(){
        $param['page']        = $this->request->param('page/d',1);
        $param['category_id'] = $this->request->param('category_id/d',0);
        $param['keyword']     = $this->request->param('keyword/s');
        app('api')->apiSign($param);
        $condition = [];
        if(empty($param['keyword']) && $param['category_id'] == 0){
            $condition['is_ad'] = 1;
        }
        if(empty($param['keyword']) && $param['category_id'] > 0){
            $condition['category_id'] = $param['category_id'];
        }
        $rel = WorkstarAsk::with('category')->app()->where($condition)->withSearch(['title'],['title' => $param['keyword']])
            ->field('update_time,category_id,id,img,title,note')
            ->order('is_top desc,sort desc,id desc')
            ->page($this->page,10)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

     /**
     * 获取问题
     **/
    public function category(){
        app('api')->apiSign();
        $rel = WorkstarAskCate::app()->field('id,title')->order('sort desc,id desc')->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }
    
     /**
     * 获取问题
     **/
    public function read(){
        $param['id'] = $this->request->param('id/d',1);
        app('api')->apiSign($param);
        $rel = WorkstarAsk::where(['id' => $param['id']])->hidden(['member_miniapp_id'])->find();
        if(empty($rel)){
            return enjson(204);
        }else{
            $html = "<b><strong><img><br><p><u><em><span>";
            $data = $rel->toArray();
            $data['content']  = strip_tags(str_replace('<img', '<img class="img"',app('util')->htmlDecode($rel['content'])),$html);
            $data['answer']   = strip_tags(str_replace('<img', '<img class="img"',app('util')->htmlDecode($rel['answer'])),$html);
            $data['category'] = $rel->category->title;
            return enjson(200,'成功',$data);
        }
    }

    /**
     * 点赞
     **/
    public function like(){
        $param['id']  = $this->request->param('id/d',1);
        app('api')->apiSign($param);
        $rel = WorkstarAsk::app()->where(['id' => $param['id']])->inc('like')->update();
        return enjson($rel ? 200 : 204);
    }
}