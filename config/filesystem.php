<?php
// +----------------------------------------------------------------------
// | 文件上传配置
// +----------------------------------------------------------------------
return [
    // 默认磁盘
    'default'  => env('filesystem.driver','local'),
    'filesize' => '10', //MB
    'fileext'  => 'jpeg,jpg,gif,bmp,png,doc,xls,mp4,m4a,mp3,aac', //文件类型
    'filemime' => 'image/jpeg,image/png,image/gif,image/webp,video/mp4,audio/mpeg,audio/midi,audio/mp4a,audio/x-m4a,audio/ogg,video/webm,audio/aac,audio/x-aac,audio/wav,audio/x-wav,audio/aiff',
    // 磁盘列表
    'disks'   => [

        //安全路径
        'local'  => [
            'type' => 'local',
            'root' => app()->getRuntimePath() . 'storage',
        ],

        'public' => [
            'type'       => 'local',
            'root'       => app()->getRootPath() . 'public/res',
            'url'        => '/res',     //不要斜杠结尾，此处为URL地址域名。
            'visibility' => 'public',
        ],

        //阿里云
        'aliyun' => [
            'type'         => 'aliyun',
            'accessId'     => '',
            'accessSecret' => '',
            'bucket'       => '',
            'endpoint'     => '',
            'url'          => '',//不要斜杠结尾，此处为URL地址域名。
        ],

        //七牛
        'qiniu'  => [
            'type'      => 'qiniu',
            'accessKey' => '',
            'secretKey' => '',
            'bucket'    => '',
            'url'       => '',//不要斜杠结尾，此处为URL地址域名。
        ],

        //腾讯云
        'qcloud' => [
            'type'            => 'qcloud',
            'region'          => 'ap-beijing', //bucket 所属区域 英文
            'appId'           => '', // 域名中数字部分
            'secretId'        => '',
            'secretKey'       => '',
            'bucket'          => '',
            'timeout'         => 60,
            'connect_timeout' => 60,
            'url'             => '',
            'scheme'          => 'https',
            'read_from_cdn'   => false,
        ]
    ],
];
