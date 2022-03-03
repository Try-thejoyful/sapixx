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
use app\workstar\model\WorkstarCompany;

class Company extends Common{

    
    /**
     * 企业信息
     * @return void
     */
    public function index(){
        if(IS_AJAX){
            $data = [
                'title'             => $this->request->param('title/s'),
                'content'           => $this->request->param('content/s'),
                'logo'              => $this->request->param('logo/s'),
                'phone'             => $this->request->param('phone/s'),
                'address'           => $this->request->param('address/s'),
                'longitude'         => $this->request->param('longitude/s'),
                'latitude'          => $this->request->param('latitude/s')
            ];
            $this->validate($data,'Company.edit');
            $company = WorkstarCompany::apps()->find();
            if($company){
                $result =  WorkstarCompany::where(['member_miniapp_id' => $this->request->weapp->id])->update($data);
            }else{
                $data['member_miniapp_id'] = $this->request->weapp->id;
                $result =  WorkstarCompany::create($data);
            }
            if($result){
                return enjson(200,'操作成功',['url'=>url('card/index')]);
            }else{
                return enjson(0);
            }
        }else{
            $view['info']  = WorkstarCompany::apps()->find();
            return view()->assign($view);
        }
    }
}