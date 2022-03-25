<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 小程序公共接口
 */
namespace platform\apis\controller\common;
use base\ApiController;

class Upload extends ApiController
{
     /**
     * API文件统一上传服务
     */
    public function index(){
        if(IS_POST){
            return json($this->app->upload->start(false,'tenant'));
        }else{
            return enjson(404);
        }
    }
}