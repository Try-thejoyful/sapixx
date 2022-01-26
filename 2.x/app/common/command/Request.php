<?php
namespace app\common\command;

// 应用请求对象类
class Request extends \think\Request
{
    protected $filter = ['htmlspecialchars','trim'];

    
}
