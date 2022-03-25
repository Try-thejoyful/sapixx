<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 后台管理基础控制器
 */
namespace base;

class AdminController extends BaseController{

    protected $middleware = ['admin'];

    /**
     * 文件统一上传服务
     */
    public function upload(){
        if(IS_POST){
            $private = $this->request->param('private/d',0);
            return json($this->app->upload->start($private?true:false,'admin'));
        }else{
            $this->error('Not Found',404);
        }
    }
}