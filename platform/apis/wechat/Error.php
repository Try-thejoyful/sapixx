<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 空控制器
 */
namespace platform\apis\wechat;

class Error
{
     /**
     * 空的控制器空方法
     * @param string $method
     * @param array  $args
     * @return void
     */
    public function __call($method, $args)
    {
        return $this->message($method);
    }

    /**
     * 微信事件验证
     * @return json
     */
    public function message($appid)
    {
        return enjson(403,$appid.'微信开放平台事件接受1');
    }
}
