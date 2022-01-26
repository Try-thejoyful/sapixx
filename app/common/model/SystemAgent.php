<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 代理管理
 */
namespace app\common\model;
use app\common\model\SystemMember;
use think\Model;

class SystemAgent extends Model{

    protected $json      = ['ids'];
    protected $jsonAssoc = true;
    protected $autoWriteTimestamp = true;

    //编辑创客的关联的优惠券
    public static function editIds(int $id,$ids){
        $info = self::where(['id' => $id])->find();
        if(empty($info->ids)){
            $info->ids = $ids;
        }else{
            $info->ids = array_merge($info->ids,$ids);
        }
        return $info->save();
    }
}