<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 用户服务引入
 */

declare (strict_types = 1);

namespace base\constant;
use base\logic\Sms;
use base\logic\Upload;
use base\logic\Wechat;
use base\logic\Wepay;
use think\Service;

/**
 * 微信App基础服务
 */
class InitLogic extends Service {
    //快速绑定
    public array $bind = [
        'wechat' => Wechat::class, //微信服务
        'wepay'  => Wepay::class,  //WeChat Pay
        'sms'    => Sms::class,    //短信服务
        'upload' => Upload::class, //上传服务
    ];
}
