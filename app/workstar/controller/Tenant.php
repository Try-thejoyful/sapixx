<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 知识库管理 
 */
namespace app\workstar\controller;

use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarTask;
use util\Ary;

class Tenant extends Common{

    /**
     * App欢迎页
     */
    public function index(){
        return redirect((string)url('workstar/task/index'));
    }
}