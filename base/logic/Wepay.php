<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 微信支付服务
 */
namespace base\logic;
use think\Request;
use think\Service;
use think\facade\Config;

class Wepay extends Service
{
  
    public function __construct(Request $request)
    {
        $this->request  = $request;
        $this->config   = Config::get('config');
    }
}