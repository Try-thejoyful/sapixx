<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 用户关系
 */
declare (strict_types = 1);

namespace base\model;
use base\BaseModel;
use think\Request;

class SystemUserRelation extends BaseModel {
    /**
     * 用户信息关联
     */
    public function user() {
        return $this->hasOne('SystemUser', 'id', 'uid');
    }

    /**
     * 用户信息关联
     */
    public function parentUser() {
        return $this->hasOne('SystemUser', 'id', 'parent_id');
    }

    /**
     * 创建用户关系
     * @param integer $uid   当前用户ID
     * @param integer $parent_id 上级用户ID
     */
    public static function addLayer(int $uid, int $parent_id) {
        try {
            //防护:上级不能是自己,也不能是自己的下级,否则关系链成环(会导致买家从自己订单里拿佣金)
            if (empty($uid) || $uid == $parent_id) {
                return false;
            }
            if (SystemUserRelation::where(['uid' => $parent_id, 'parent_id' => $uid])->count() > 0) {
                return false;
            }
            $result = SystemUserRelation::where(['uid' => $uid])->findOrEmpty();
            if ($result->isEmpty() == false) {
                return false;
            }
            //读取上级的关系链,按"从近到远"重建本用户的连续层级
            $layer = SystemUserRelation::where(['uid' => $parent_id])->field(['uid', 'parent_id', 'layer'])->order('layer asc')->select();
            $data  = [['uid' => $uid, 'parent_id' => $parent_id, 'layer' => 1]];
            $index = 2;
            $seen  = [$uid => true, $parent_id => true];
            foreach ($layer as $value) {
                //防护:跳过自引用及重复的上级(上级链存在脏数据时),保证层级连续
                if (isset($seen[(int) $value->parent_id])) {
                    continue;
                }
                $seen[(int) $value->parent_id] = true;
                $data[]                        = ['uid' => $uid, 'parent_id' => $value->parent_id, 'layer' => $index];
                ++$index;
            }
            SystemUserRelation::limit(100)->insertAll($data);
            //创建邀请关系后事件
            try {
                invoke(fn(Request $request) => eventer('UserRelationAfter', empty($request->app->appname) ? 'tenant' : $request->app->appname, $data));
            } catch (\Exception $e) {
                // 记录事件执行异常但不中断主流程
            }
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 清理关系脏数据,并对受影响用户重建连续层级
     * @param array $uids 需要处理的用户ID,为空则处理全表
     * @return void
     */
    public static function clearDirty(array $uids = []) {
        //删除"自己指向自己"的脏数据(重排用户关系时可能产生)
        $query = SystemUserRelation::whereRaw('uid = parent_id');
        if (! empty($uids)) {
            $query->whereIn('uid', array_unique($uids));
        }
        $query->delete();
        //删除脏数据后可能造成层级断档,按原顺序重建连续层级
        $targets = empty($uids) ? SystemUserRelation::field('uid')->group('uid')->column('uid') : array_unique($uids);
        foreach ($targets as $targetUid) {
            $rows  = SystemUserRelation::where(['uid' => $targetUid])->order('layer asc,id asc')->select();
            $layer = 1;
            foreach ($rows as $row) {
                if ((int) $row->layer != $layer) {
                    SystemUserRelation::where(['id' => $row->id])->update(['layer' => $layer]);
                }
                ++$layer;
            }
        }
    }

    /**
     * 邀请溯源
     * @param int $uid 用户ID
     * @return array
     */
    public static function source(int $uid) {
        $layer = self::uid($uid)->where('parent_id', '>', 0)->field('parent_id,layer,uid')->order('layer desc')->select()->toArray();
        if (empty($layer)) {
            $self = SystemUser::where(['id' => $uid])->field('id,nickname,invite_code,face,phone,create_time')->append(['as_face', 'as_nickname', 'as_phone'])->find()->toArray();
            return [$self];
        }
        $parent_id = array_column($layer, 'parent_id');
        $allIds    = $parent_id;
        $allIds[]  = $uid;
        $info      = SystemUser::whereIn('id', $allIds)->field('id,nickname,invite_code,face,phone,create_time')->append(['as_face', 'as_nickname', 'as_phone'])->select()->toArray();
        $key       = array_column($info, 'id');
        $arr       = array_combine($key, $info);
        $data      = [];
        foreach ($parent_id as $value) {
            $data[] = $arr[$value];
        }
        $data[] = $arr[$uid];
        return $data;
    }

    /**
     * 查询伞下用户
     * @param int $uid 用户ID
     * @return array
     */
    public static function pyramid(int $uid) {
        $layer = self::with(['user'])->where(['parent_id' => $uid, 'layer' => 1])->select();
        $data  = [];
        $i     = 0;
        foreach ($layer as $value) {
            $data[$i]['name']     = $value->user->nickname . ' ( ' . ($value->user->phone ?? '未绑定') . ' )';
            $data[$i]['title']    = $value->user->invite_code;
            $data[$i]['id']       = $value['uid'];
            $data[$i]['isParent'] = self::where(['parent_id' => $value->uid, 'layer' => 1])->count() ? true : false;
            ++$i;
        }
        return $data;
    }
}
