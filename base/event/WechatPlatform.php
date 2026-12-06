<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 平台App消息Event
 */

declare (strict_types = 1);

namespace base\event;
use base\model\SystemTenant;

class WechatPlatform {
    /**
     *默认消息处理
     * @param string $param = ['message' =>[],'client' => []]
     */
    public function onMessage($param) {
        return config('config.wechat_account.text');
    }

    /**
     * Scan打开Official Account
     * 判断认证EventKey的token码是否超过了38位,超过了是登录否则就是绑定
     * @param array $param = ['message' =>[],'client' => []]
     */
    public function onScan($param) {
        try {
            $text    = config('config.wechat_account.text');
            $message = $param['message'];
            if (empty($message['EventKey'])) {
                return $text;
            }
            $tencent_id = app('code')->de($message['EventKey']);
            if (! $tencent_id) {
                return $text;
            }
            if (strlen($tencent_id) == 18) {
                                                                                                                                //登录
                $tenant = SystemTenant::where(['wechat_id' => $message['FromUserName']])->field('id,ticket,wechat_id')->find(); //登录
                if (empty($tenant)) {
                    return $text;
                }
                $tenant->ticket = $tencent_id;
            } else {
                                                                                                            //绑定
                $tenant = SystemTenant::where(['id' => $tencent_id])->field('id,ticket,wechat_id')->find(); //绑定
                if (empty($tenant)) {
                    return $text;
                }
                $tenant->wechat_id = $message['FromUserName'];
                $tenant->ticket    = $message['EventKey'];
            }
            $tenant->save();
            return $text;
        } catch (\Exception $e) {
            return 'QR scan succeeded, but account auth failed';
        }
    }

    /**
     * FollowOfficial Account
     * 判断认证EventKey的token码是否超过了18位,超过了是登录否则就是绑定
     * @param array $param = ['message' =>[],'client' => []]
     */
    public function onSubscribe($param) {
        try {
            $text    = config('config.wechat_account.text');
            $message = $param['message'] ?? [];
            $event_key = $message['EventKey'] ?? '';
            if ($event_key === '') {
                return $text;
            }
            $eventey    = substr($event_key, 8);
            $tencent_id = app('code')->de($eventey);
            if (! $tencent_id) {
                return $text;
            }
            if (strlen($tencent_id) == 18) {
                                                                                                                                //登录
                $tenant = SystemTenant::where(['wechat_id' => $message['FromUserName']])->field('id,ticket,wechat_id')->find(); //登录
                if (empty($tenant)) {
                    return $text;
                }
                $tenant->ticket = $tencent_id;
            } else {
                                                                                                            //绑定
                $tenant = SystemTenant::where(['id' => $tencent_id])->field('id,ticket,wechat_id')->find(); //绑定
                if (empty($tenant)) {
                    return $text;
                }
                $tenant->wechat_id = $message['FromUserName'];
                $tenant->ticket    = $eventey;
            }
            $tenant->save();
            return config('config.wechat_account.text');
        } catch (\Exception $e) {
            return 'Follow succeeded, but account auth failed';
        }
    }

    /**
     * 取消Official Account
     * @param array $param = ['message' =>[],'client' => []]
     */
    public function onUnsubscribe($param) {
        try {
            $text = config('config.wechat_account.text');
            if (empty($param['message']['FromUserName'])) {
                return $text;
            }
            $wecaht_id = $param['message']['FromUserName'];
            $tenant    = SystemTenant::where(['wechat_id' => $wecaht_id])->field('id,ticket,wechat_id')->find();
            if (empty($tenant)) {
                return $text;
            }
            $tenant->wechat_id = null;
            $tenant->save();
            return $text;
        } catch (\Exception $e) {
            return 'Unsubscribed';
        }
    }
}
