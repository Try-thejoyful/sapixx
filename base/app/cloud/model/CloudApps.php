<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 应用盒子应用
 */
declare(strict_types=1);

namespace base\app\cloud\model;

use base\BaseModel;

class CloudApps extends BaseModel
{

    //模型配置
    protected function getOptions(): array
    {
        return [
            'autoWriteTimestamp' => true,
        ];
    }
}
