<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @api 打印机配置
 */
namespace app\workstar\api\v1_0;
use app\workstar\model\WorkstarConfig;
use base\ApiController;

class Config extends ApiController{

    protected $middlewares = ['app\workstar\middleware\Engineer'];
    protected $acl         = ['index','edit'];
    protected $method      = ['edit' => 'post'];

    //工程师列表
    public function index(){
        $info  = WorkstarConfig::apps()->find();
        return enjson($info?200:204,$info);
    }

    //工程师列表
    public function edit(){
        $data['memberCode']= $this->request->param('member/s');
        $data['apiKey']    = $this->request->param('apikey/s');
        $data['deviceNo']  = $this->request->param('deviceno/s');
        $data['select']    = 3;
        $data['printer']   = [
            'width'    => $this->request->param('width/d',400),
            'height'   => $this->request->param('height/d',300),
            'mx'       => $this->request->param('mx/d',0),
            'my'       => $this->request->param('my/d',0),
            'degree'   => $this->request->param('degree/d',0),
            'qrcodebg' => $this->request->param('qrcodebg/s',''),
            'x'        => $this->request->param('x/d',0),
            'y'        => $this->request->param('y/d',0),
        ];
        $this->validate($data,'Config.edit');
        $config = WorkstarConfig::apps()->find();
        if($config){
            WorkstarConfig::apps()->update($data);
        }else{
            $data['apps_id'] = $this->request->apps->id;
            WorkstarConfig::create($data);
        }
        return enjson(200);
    }
}