<?php

/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 后台首页
 */

namespace platform\apis\v1;

use base\BaseController;

class Error
{
    public function __call($method, $args)
    {
        return 'error request!';
    }
}
