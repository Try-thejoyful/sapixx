<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 独立App消息Event
 */

declare (strict_types = 1);

namespace base\event;
use base\model\SystemAppsRelease;

class WechatMessage {
    /**
     * Mini Program审核状态推送
     * @param array $param ['message' => 'service message, 'client' ='client object']
     */
    public function onWeapp($param) {
        if (! empty($param['client'])) {
            $client  = $param['client'];
            $release = SystemAppsRelease::where(['apps_id' => $client->apps_id, 'client_id' => $client->id])->find();
            if (empty($release)) {
                return 'fail';
            }
            if ($release->is_commit == 2) {
                $message = $param['message'];
                switch ($message['Event']) {
                case 'weapp_audit_success':
                    $release->state     = 0;
                    $release->is_commit = 2;
                    break;
                case 'weapp_audit_fail':
                    $release->is_commit = 0;
                    $release->state     = 0;
                    $release->reason    = $message['Reason'];
                    break;
                case 'weapp_audit_delay':
                    $release->state  = 1;
                    $release->reason = $message['Reason'];
                    break;
                }
                $release->save();
                return 'success';
            }
        }
        return 'fail';
    }

    /**
     * 默认消息处理
     * @param array $param ['message' => 'service message, 'client' ='client object']
     */
    public function onMessage($param) {
        return 'Message';
    }

    /**
     *Scan
     * @param array $param ['message' => 'service message, 'client' ='client object']
     */
    public function onScan($param) {
        return 'Scan';
    }

    /**
     *Follow
     * @param array $param ['message' => 'service message, 'client' ='client object']
     */
    public function onSubscribe($param) {
        return 'Follow';
    }

    /**
     *Unfollow
     * @param array $param ['message' => 'service message, 'client' ='client object']
     */
    public function onUnsubscriben($param) {
        return 'Unfollow';
    }
}
