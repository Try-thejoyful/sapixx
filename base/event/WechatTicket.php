<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 微信开放平台授权Event
 */

declare (strict_types = 1);

namespace base\event;
use think\facade\Event;
use util\Dir;

class WechatTicket {
    /**
     * 微信开放平台推送Event
     * @param mixed $message 开放平台推送的消息对象
     * @return void
     */
    public function onWithMessage($message) {
        $appPath = Dir::getDir(PATH_APP, FORBIDEN);
        foreach ($appPath as $value) {
            try {
                $wechat_ticket = PATH_APP . $value . DS . 'event' . DS . 'WechatTicket.php';
                $namespace     = "app\\{$value}\\event\\WechatTicket";
                if (is_file($wechat_ticket) && class_exists($namespace) && method_exists($namespace, 'handle')) {
                    Event::listen($value, $namespace);
                    Event::trigger($value, $message);
                }
            } catch (\Exception $e) {
                //错误跳过
            }
        }
    }

    /**
     *处理授权 succeededEvent
     * @param mixed $message 开放平台推送的消息对象
     * @return void
     */
    public function onAuthorize($message) {}

    /**
     *处理授权更新Event
     * @param mixed $message 开放平台推送的消息对象
     * @return void
     */
    public function onAuthorizeUpdated($message) {}

    /**
     *处理授权取消Event
     * @param mixed $message 开放平台推送的消息对象
     * @return void
     */
    public function onUnauthorized($message) {}

    /**
     *处理 VerifyTicket 推送Event
     * @param mixed $message 开放平台推送的消息对象
     * @return void
     */
    public function onVerifyTicket($message) {}
}
