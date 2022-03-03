<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 命令行
 */
namespace app\workstar\controller;
use app\common\Web;
use think\facade\Console;

class Command extends Web
{

   /**
     * 通过浏览器访问
     */
    public function index(){
        $output = Console::call('Task');
        $output->fetch();
    }
}