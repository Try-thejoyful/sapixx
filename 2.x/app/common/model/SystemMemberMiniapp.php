<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 
 * 会员应用管理
 */
namespace app\common\model;
use app\common\model\SystemMember;
use think\Model;
use util\Util;

class SystemMemberMiniapp extends Model{

    protected $autoWriteTimestamp = true;
    
    /**
     * 关联应用
     *
     * @return void
     */
    public function miniapp(){
        return $this->hasOne('SystemMiniapp','id','miniapp_id');
    }

    /**
    * 应用后台所属管理员
    * @return void
    */
    public function member(){
        return $this->hasOne('SystemMember','id','member_id');
    }

    /**
    * 应用绑定的用户端口创始人
    * @return void
    */
    public function user(){
        return $this->hasOne('SystemUser','id','uid');
    }

    /**
     * 新增更新服务ID
     *
     * @param [type] $data
     * @return void
     */
    public static function onAfterInsert($data)
    {
        $data->service_id = uuid(5,$data->id); //客户端的secretId(用户身份)
        $data->secret_key = uuid(4); //客户端的secretKey（用户秘钥）
        return $data->save();
    }

    /**
     * 用户添加编辑
     * @param  array $param 数组
     */
    public static function editer(array $param){
        $data = Util::array_remove_empty($param);
        $data['update_time'] = time();
        return self::where('id',$param['id'])->update($data);
    } 

    /**
     * 锁定用户
     * @param integer $id
     */
    public static function lock(int $id){
        $result = self::where(['id' => $id])->find();
        $result->is_lock = $result->is_lock ? 0 : 1;
        if($result->is_lock == 0){
            $member = SystemMember::where(['id' => $result->member_id])->field('is_lock')->find();
            if($member->is_lock == 1){
                return false;
            }
        }
        return $result->save();
    } 
}