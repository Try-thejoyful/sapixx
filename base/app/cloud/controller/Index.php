<?php

/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * Web端
 */
declare(strict_types=1);


namespace base\app\cloud\controller;

use base\BaseController;

class Index extends BaseController
{
    /**
     * 空资源重定位
     */
    public function __call($method, $param)
    {
        return redirect($this->request->domain());
    }
}
