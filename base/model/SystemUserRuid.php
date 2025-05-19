<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 用户ID
 */

namespace base\model;

use base\BaseModel;

class SystemUserRuid extends BaseModel
{
    /**
    * 用户信息
    * @return void
    */
    public function user()
    {
        return $this->hasOne('SystemUser', 'uid', 'id');
    }

    /**
    * 客户端ID
    * @return void
    */
    public function client()
    {
        return $this->hasOne('SystemAppsClient', 'id', 'client_id');
    }

    /**
     * 创建微信用户
     * @param mixed $data
     */
    public static function addWechatUserRuid($param)
    {
        $rel = self::apps()->where(['client_id' => $param['client_id'],'login_id' => $param['login_id']])->find();
        if($rel) {
            $rel->uid         = $param['uid'];
            $rel->login_ip    = request()->ip();
            $rel->update_time = time();
            $rel->is_delete   = 0;
            $rel->save();
            return $rel;
        }
        $data['uid']         = $param['uid'];
        $data['client_id']   = $param['client_id'];
        $data['apps_id']     = $param['apps_id'];
        $data['login_id']    = $param['login_id'];
        $data['secret']      = $param['secret'];
        $data['login_ip']    = request()->ip();
        $data['update_time'] = time();
        return self::create($data);
    }
}
