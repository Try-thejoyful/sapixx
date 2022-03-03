<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 工单
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarProcess extends BaseModel
{

    /**
     * 工程师
     *
     * @return void
     */
    public function engineer(){
        return $this->hasOne('WorkstarEngineer','uid','engineer_id');
    }
}