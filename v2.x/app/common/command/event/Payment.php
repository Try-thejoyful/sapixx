<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 初始化应用,并设置常用常量
 */
namespace app\common\command\event;
use think\facade\Request;
use think\facade\Log;

class Payment
{

   /**
     * 提交参数前
     */
    public function onStartPay($param)
    {
        if (app()->isDebug()) {
            Log::write($param);
        }
    }

    /**
    * 提交参数后
     */
    public function onEndPay($param)
    {
        if (app()->isDebug()) {
            Log::write($param);
        }
    }

    /**
    * 支付结束
     */
    public function onSuccessPay()
    {
        if (app()->isDebug()) {
            Log::write(Request::param(),'SuccessPay');
        }
    }
}