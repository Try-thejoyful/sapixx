<?php

declare (strict_types=1);
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * App同步Event
 */
return [
    'listen' => [
        'CloudSync' => ['base\app\cloud\event\CloudSync'],
        'CloudBox'  => ['base\app\cloud\event\CloudBox']
    ],
];
