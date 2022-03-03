<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 系统常用服务
 */
use base\provider\ExceptionHandle;
use base\provider\Request;
use base\provider\Paginator;
use base\logic\Wechat;
use base\logic\Sms;
use base\logic\Upload;

/**
 * 容器Provider定义文件
 * 只能在全局定义，不支持应用单独定义
 */
return [
    'think\Request'          => Request::class,
    'think\exception\Handle' => ExceptionHandle::class,
    'think\Paginator'        => Paginator::class,
    //绑定常用开发类库
    'time'   => \time\Time::class, 
    'tree'   => \tree\Tree::class,
    'filter' => \filter\Filter::class,
    'code'   => \code\Code::class,
    'ary'    => \util\Ary::class,
    'dir'    => \util\Dir::class,
    'util'   => \util\util::class,
    //常用服务
    'wechat' => Wechat::class,   //微信服务
    'sms'    => Sms::class,      //短信服务
    'upload' => Upload::class,   //上传服务
];