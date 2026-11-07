<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 用户管理
 */
declare (strict_types = 1);

namespace base\model;
use base\BaseModel;
use base\model\SystemApps;

class SystemTenant extends BaseModel {
    /**
     * 获取后转换日期格式
     * @param int $value 日期戳
     * @return string 日期格式
     */
    public function getLoginTimeAttr($value) {
        return date('Y-m-d H:i', $value);
    }

    //随机一个头绪
    public function getAvatarAttr($value) {
        $num = range(1, 5);
        shuffle($num);
        return DOMAIN . 'common/img/avatar-5.png';
    }

    /**
     * 代理身份
     */
    public function agent() {
        return $this->hasOne(SystemAgent::class, 'id', 'agent_id');
    }

    /**
     * 一对多关联租户开通的所有应用
     */
    public function apps() {
        return $this->hasMany(SystemApps::class, 'tenant_id');
    }

    /**
     * 子帐号数
     */
    public function subTenant() {
        return $this->hasMany(SystemTenant::class, 'parent_id');
    }

    /**
     * 添加编辑
     * @param  array $param 数组
     */
    public static function edit(array $param) {
        $data['phone_id'] = $param['phone_id'];
        $data['username'] = $param['username'];
        $data['agent_id'] = $param['agent_id'] ?? 0;
        if (isset($param['id']) && $param['id'] > 0) {
            if (! empty($param['password'])) {
                $data['password'] = password_hash(md5($param['password']), PASSWORD_DEFAULT);
            }
            if (! empty($param['safe_password'])) {
                $data['safe_password'] = password_hash(md5($param['safe_password']), PASSWORD_DEFAULT);
            }
            self::where(['id' => $param['id']])->update($data);
            return self::find($param['id']);
        } else {
            $data['parent_id']     = $param['parent_id'] ?? 0;
            $data['lock_config']   = $param['lock_config'] ?? 0;
            $data['password']      = empty($param['password']) ? password_hash(md5('123456'), PASSWORD_DEFAULT) : password_hash(md5($param['password']), PASSWORD_DEFAULT);
            $data['safe_password'] = empty($param['safe_password']) ? password_hash(md5(substr($param['phone_id'], -6)), PASSWORD_DEFAULT) : password_hash(md5($param['safe_password']), PASSWORD_DEFAULT);
            $data['login_ip']      = request()->ip();
            $data['login_time']    = time();
            return self::create($data);
        }
    }

    /**
     * 锁定用户
     * @param integer $id
     */
    public static function lock(int $id) {
        $result = self::where(['id' => $id])->find();
        if (empty($result)) {
            return false;
        }
        $result->is_lock = $result->is_lock ? 0 : 1;
        if ($result->is_lock) {
            SystemApps::where(['tenant_id' => $id])->update(['is_lock' => 1]);
        }
        return $result->save();
    }

    /**
     * 锁定用户
     * @param integer $id
     */
    public static function lockConfig(int $id) {
        $result = self::where(['id' => $id])->find();
        if (empty($result)) {
            return false;
        }
        $result->lock_config = $result->lock_config ? 0 : 1;
        return $result->save();
    }

    /**
     * 增加金额
     * @param int $tenant_id
     * @param float $money
     */
    public static function moneyInc($tenant_id, $money) {
        $bank = self::where(['id' => $tenant_id])->find();
        if ($bank) {
            $bank->inc('money', $money);
            $bank->update_time = time();
            return $bank->save();
        }
        return false;
    }

    /**
     * 金额减少
     * @param int $tenant_id
     * @param float $money
     */
    public static function moneyDec($tenant_id, $money) {
        $bank = self::where(['id' => $tenant_id])->find();
        if ($bank) {
            //判断余额
            if (money($bank->money + $bank->lock_money) < $money) {
                return false;
            }
            //减少余额
            if ($bank->money >= $money) {
                $bank->dec('money', $money);
            } else {
                //余额不足部分从赠送账户扣减,显式转float后计算,避免字符串隐式转换
                $bank->dec('lock_money', money((float)$money - (float)$bank->money));
                $bank->money = 0;
            }
            $bank->update_time = time();
            return $bank->save();
        }
        return false;
    }
}
