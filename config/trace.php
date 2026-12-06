<?php
// +----------------------------------------------------------------------
// | Trace设置 开启调试模式后有效
// +----------------------------------------------------------------------
return [
    // 内置Html和Console两种方式 支持Plugin
    'type'    => 'console',
    'tabs' => [
        'base'                 => 'Base',
        'file'                 => 'Files',
        'error|notice|warning' => 'Errors',
        'sql'                  => 'SQL',
        'debug|info'           => 'Debug',
    ],
    // 读取的日志通道名
    'channel' => 'sql',
];
