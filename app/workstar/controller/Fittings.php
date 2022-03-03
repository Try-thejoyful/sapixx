<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 备件管理
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarFittings;
use app\workstar\model\WorkstarFittingsBill;
use app\workstar\model\WorkstarCategory;
use app\workstar\model\WorkstarBrand;

class Fittings extends Common{

    /**
     * 列表
     */
    public function index($keyword = '',int $guest_id = 0){
        $view['lists']   = WorkstarFittings::apps()->withSearch(['title'],['title' => $keyword])->order('id desc')->paginate($this->pages);
        $view['keyword'] = $keyword;
        return view()->assign($view);
    }

    /**
     * 备件使用日志
     */
    public function bill(){
        $view['lists'] = WorkstarFittingsBill::apps()->order('id desc')->paginate($this->pages);
        return view()->assign($view);
    }
   
    /**
     * 添加订单
     */
    public function edit(int $id = 0){
        if(IS_POST){
            $data = [
                'member_miniapp_id' => $this->request->weapp->id,
                'brand_id'          => $this->request->param('brand_id/d'),
                'category_id'       => $this->request->param('category_id/d'),
                'order_sn'          => $this->request->param('order_sn/s'),
                'title'             => $this->request->param('title/s'),
                'model'             => $this->request->param('model/s'),
                'note'              => $this->request->param('note/s'),
                'price'             => $this->request->param('price/f',0)
            ];
            $this->validate($data,'Product.edit');
            if($id){
                $result = WorkstarFittings::apps()->where(['id' => $id])->update($data);
            }else{
                $result = WorkstarFittings::create($data);
            }
            return enjson($result?200:0);
        }else{
            $view['info']     = WorkstarFittings::apps()->where(['id' => $this->request->param('id/d')])->find();
            $view['category'] = WorkstarCategory::where(['member_miniapp_id' => $this->request->weapp->id])->field('id,title')->order('sort desc,id desc')->select()->toArray();
            $view['brand']    = WorkstarBrand::where(['member_miniapp_id' => $this->request->weapp->id])->field('id,title')->order('sort desc,id desc')->select()->toArray();
            return view()->assign($view);
        }
    }

    //删除
    public function delete(int $id){
        $fittings = WorkstarFittingsBill::where(['fittings_id' => $id])->find();
        if($fittings){
            return enjson(0,'备件已有使用记录,禁止删除');
        }
        $result = WorkstarFittings::apps()->where(['id' => $id])->delete();
        return enjson($result?200:0,'操作成功');
    }

 /**
     * 排序
     */
    public function sort(){
        if(IS_AJAX){
            $data = [
                'sort' => $this->request->param('sort/d'),
                'id'   => $this->request->param('id/d'),
            ];
            $this->validate($data,'ask.sort');
            $result = WorkstarFittings::update(['sort' => $data['sort'],'id' => $data['id']]);
            return enjson($result?200:0);
        }
    }

    /**
     * 锁定
     * @param integer $id 用户ID
     */
    public function islock(int $id){
        if(IS_AJAX){
            $result = WorkstarFittings::apps()->where(['id' => $id])->find();
            if($result->is_delete == 1){
                return FALSE;
            }
            $result->is_lock = $result->is_lock ? 0 : 1;
            return enjson($result->save()?200:0);
        } 
    }
}