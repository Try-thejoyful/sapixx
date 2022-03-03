<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 帐号管理
 */
namespace app\workstar\command;
use app\workstar\model\WorkstarTask;
use think\console\Command;
use think\console\Input;
use think\console\input\Argument;
use think\console\Output;

class Task extends Command
{
    
    protected function configure()
    {
        $this->setName('Task')->addArgument('name',Argument::OPTIONAL);
    }

    protected function execute(Input $input, Output $output)
    {
        WorkstarTask::where(['is_lock' => 1])->where('update_time','<=', time()-30)->update(['is_lock' => 0]);
    }
}