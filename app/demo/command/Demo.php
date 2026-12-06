<?php
/**
 * @copyright   Copyright (c) 2017-2030   All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * Demo命令行实例
 */
namespace app\demo\command;

use think\console\Command;
use think\console\Input;
use think\console\Output;

class Demo extends Command
{
    protected function configure()
    {
        $this->setName('demo');
        $this->setDescription('This is the demo app console');
    }

    protected function execute(Input $input, Output $output)
    {
        $output->writeln("Hello World");
    }
}