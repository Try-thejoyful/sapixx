<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 微信开放平台授权事件
 */
declare (strict_types = 1);
namespace base\event;

class WechatTicket
{

    /**
     *处理授权成功事件 
    */
    public function onAuthorize($message){
        
    }

    /**
     *处理授权更新事件 
    */
    public function onAuthorizeUpdated($message){
       
    }

    /**
     *处理授权取消事件 
    */
    public function onUnauthorized($message){
        
    }

    /**
     *处理 VerifyTicket 推送事件
    */
    public function onVerifyTicket($message){
        
    }

    /**
     *其它事件类型
    */
    public function onWithMessage($message){
        
    }
}
