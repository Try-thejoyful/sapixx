<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 知识库
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarAsk extends BaseModel{

    //栏目名称
    public function category(){
        return $this->hasOne('WorkstarAskCate','id','category_id');
    }

    //搜索
    public function searchTitleAttr($query, $value, $data){
        if(!empty($value)){
            $query->where('title','like',  '%'.$value .'%');
        }
    }
    
    //添加或编辑
    public static function edit($param){
        $data['title']       = $param['title'];
        $data['category_id'] = $param['category_id'];
        $data['img']         = $param['img'];
        $data['note']        = $param['note'];
        $data['content']     = $param['content'];
        $data['answer']      = $param['answer'];
        if(empty($param['id'])){
            $data['member_miniapp_id'] = $param['member_miniapp_id'];
            return self::create($data);
        }else{
            return self::update($data,['id'=>$param['id']]);
        }
    }

    //推荐
    public static function ad(int $id){
        $result = self::where(['id' => $id])->find();
        $data['is_ad'] = $result['is_ad'] ? 0 : 1;
        return self::where('id',$id)->update($data);
    }

    //置顶
    public  static function top(int $id){
        $result = self::where(['id' => $id])->find();
        $data['is_top'] = $result['is_top'] ? 0 : 1;
        return self::where('id',$id)->update($data);
    }
}