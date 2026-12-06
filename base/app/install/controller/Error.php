<?php
/**
 * @copyright 2026 All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @author pillar<ltmn@qq.com>
 * 空控制器
 */
declare(strict_types=1);

namespace base\app\install\controller;

class Error
{
     /**
     * 空的控制器空方法
     * @param string $method
     * @param array  $args
     */
    public function __call($method, $args)
    {
        if (is_file(PATH_STORAGE.DS.'install.lock'))
        {
            exit('Delete install.lock before running the SAPI++ installer!');
        }
        return redirect((string)url('index/index'));
    }
}