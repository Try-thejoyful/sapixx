<?php
return [
    // 需要自动创建的目录
    '__dir__'    => ['api','api/v1_0','config','controller','model','package','package/database','package/static','validate','view'],
    // 需要自动创建的文件
    '__file__'   => ['config/admin.php','config/Tenant.php','config/version.php','api/v1_0/Index.php'],
    // 需要自动创建的控制器
    'controller' => ['Admin','Tenant','../api/v1_0/Index'],
    // 需要自动创建的模型
    'model'      => ['AppTest'],
    // 需要自动创建的模板
    'view'       => ['index/index'],
];