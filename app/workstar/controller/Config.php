<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 企业简介
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarConfig;

class Config extends Common{

    
    /**
     * 配置文件
     * @return void
     */
    public function index(){
        if(IS_AJAX){
            $data = [
                'memberCode' => $this->request->param('memberCode/s'),
                'apiKey'     => $this->request->param('apiKey/s'),
                'deviceNo'   => $this->request->param('deviceNo/s'),
                'select'     => $this->request->param('select/d',0),
                'printer'    => $this->request->param('printer/a'),
            ];
            $this->validate($data,'Config.edit');
            $company = WorkstarConfig::apps()->find();
            if($company){
                $result =  WorkstarConfig::where(['member_miniapp_id' => $this->request->weapp->id])->update($data);
            }else{
                $data['member_miniapp_id'] = $this->request->weapp->id;
                $result =  WorkstarConfig::create($data);
            }
            if($result){
                return enjson(200,'操作成功',['url'=>url('config/index')]);
            }else{
                return enjson(0);
            }
        }else{
            $view['info'] = WorkstarConfig::apps()->find();
            $view['printer'] = config('config')['printer'];
            return view()->assign($view);
        }
    }
}