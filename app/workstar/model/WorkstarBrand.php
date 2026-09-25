<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 产品品牌
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarBrand extends BaseModel{

    //添加或编辑
    public static function edit(array $param){
        $data['title'] = $param['title'];
        $data['sort']  = $param['sort'];
        if(empty($param['id'])){
            $data['apps_id'] = $param['apps_id'];
            return self::create($data);
        }else{
            return self::update($data,['id'=>(int)$param['id']]);
        }
    } 

    /**
     * 标题名称
     * @param mixed $value
     * @param array $data
     * @return string|null
     */
    public function getNameAttr(mixed $value, array $data): ?string
    {
        return $data['title'];
    }

    /**
     * 标题名称
     * @param mixed $value
     * @param array $data
     * @return string|null
     */
    public function getTextAttr(mixed $value, array $data): ?string
    {
        return $data['title'];
    }
}