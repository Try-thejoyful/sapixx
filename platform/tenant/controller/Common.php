<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 租户调用模块
 */
namespace platform\tenant\controller;
use base\TenantController;

class Common extends TenantController
{
    /**
     * 文件统一上传服务
     */
    public function upload(){
        if(IS_POST){
            $disk = $this->request->param('private',false)?'local':'';
            return json($this->app->upload->start($disk));
        }
    } 

    /**
     * 进入租户
     */
    public function tenant(){
        return redirect((string)url('tenant/index/index'),302);
    } 
}