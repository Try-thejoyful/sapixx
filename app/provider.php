<?php
/**
 * @copyright   Copyright (c) 2022  All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @author: pillar <ltmn@qq.com>
 * 批量绑定对象到容器中
 */
use base\provider\ExceptionHandle;
use base\provider\Request;
use base\provider\Paginator;
use time\Time;
use tree\Tree;
use filter\Filter;
use code\Code;
use util\Ary;
use util\Dir;
use util\Util;

return [
    'think\Request'          => Request::class,
    'think\exception\Handle' => ExceptionHandle::class,
    'think\Paginator'        => Paginator::class,
    'time'                   => Time::class,
    'tree'                   => Tree::class,
    'filter'                 => Filter::class,
    'code'                   => Code::class,
    'ary'                    => Ary::class,
    'dir'                    => Dir::class,
    'util'                   => Util::class
];
