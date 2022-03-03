<?php

/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 小程序公共接口
 */

namespace app\common\api\v1;

use base\ApiController;
use base\model\SystemUser;
use base\model\SystemApps;
use base\model\SystemUserRelation;
use think\Request;

class Index extends ApiController
{

    //登录的用户才允许访问
    //  protected $middleware = ['apiAuth'];

    /*
    * 判断是否应用创始人
    * @return void
    */
    public function index()
    {
        return enjson(200, 'tstt');
    }
}
