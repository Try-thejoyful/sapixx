<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @api 客户管理
 */
namespace app\workstar\api\v1_0;
use base\ApiController;
use app\workstar\model\WorkstarGuest;
use app\workstar\model\WorkstarFittingsBill;
use app\workstar\model\WorkstarSale;
use app\workstar\model\WorkstarTask;
use base\model\SystemUser;

class Guest extends ApiController{

    //工程师
    protected $middlewares = ['app\workstar\middleware\Engineer' => ['except' => ['find']]];
    //需要登录的method
    protected $acl         = ['index','find','counts','edit','task'];
    //请求类型
    protected $method      = ['edit' => 'post'];
    
    //列表
    public function index(){
        $param['page']    = $this->request->param('page/d',1);
        $param['keyword'] = $this->request->param('keyword');
        $rel  = WorkstarGuest::apps()->with(['user'])->withSearch(['title'],['title' => $param['keyword']])
            ->append(['typestext'])->hidden(['apps_id','uid'])
            ->page($this->page,10)
            ->order('id desc')->select();
        return enjson($rel?200:204,$rel);
    }

    //详情
    public function find(){
        $id = $this->request->param('id/d',0);
        if(!$id) return enjson(204);
        $rel = WorkstarGuest::apps()->with(['user'])->append(['typestext'])->where(['id' => $id])->find();
        return enjson($rel?200:204,$rel);
    }
    
    //客户数据
    public function counts(int $id){
        $list['all']      = WorkstarTask::apps()->where(['guest_id' => $id])->count();
        $list['type0']    = WorkstarTask::apps()->where(['guest_id' => $id])->where(['type' => 0])->count();
        $list['type1']    = WorkstarTask::apps()->where(['guest_id' => $id])->where(['type' => 1])->count();
        $list['type2']    = WorkstarTask::apps()->where(['guest_id' => $id])->where(['type' => 2])->count();
        $list['type3']    = WorkstarTask::apps()->where(['guest_id' => $id])->where(['type' => 3])->count();
        $list['type4']    = WorkstarTask::apps()->where(['guest_id' => $id])->where(['type' => 4])->count();
        $list['price']    = WorkstarTask::apps()->where(['guest_id' => $id])->where(['type' => 2])->sum('price');
        $list['product']  = WorkstarSale::apps()->where(['guest_id' => $id])->count();
        $list['fittings'] = WorkstarFittingsBill::apps()->where(['guest_id' => $id])->count();
        return enjson(200,$list);
    }

    //添加客户
    public function edit(){
        if(!$this->request->engineer->level){
            return enjson(403,'工程师无权进行客户管理');
        }
        $param = $this->request->only(['id' => 0,'uid' => 0,'title','liaison','address','telphone','latitude' ,'longitude','types' => 0,'level','sign_date','notes'=>''],'post');
        $this->validate($param,'Guest.edit');
        if($param['uid'] && !SystemUser::apps()->where(['id' => $param['uid']])->count()){
            return enjson(403,'未找到绑定的客户微信帐号');
        }
        $data['title']     = $param['title'];
        $data['liaison']   = $param['liaison'];
        $data['address']   = $param['address'];
        $data['telphone']  = $param['telphone'];
        $data['longitude'] = $param['longitude'];
        $data['latitude']  = $param['latitude'];
        $data['types']     = $param['types'];
        $data['level']     = $param['level'];
        $data['sign_date'] = strtotime($param['sign_date']);
        $data['notes']     = $param['notes'];
        if(empty($param['id'])){
            if($param['uid'] && WorkstarGuest::apps()->uid($param['uid'])->count()){
                return enjson(403,'微信ID已被绑定,禁重复绑定');
            }
            $data['number']  = date('Ymd-Hi').'-'.getcode(6);
            $data['apps_id'] = $this->request->apps->id;
            $data['uid']     = $param['uid'];
            WorkstarGuest::create($data);
        }else{
            if($param['uid']){
                $rel = WorkstarGuest::apps()->where(['id' => $param['id']])->find();
                if($rel && ($rel->uid == 0 || $rel->uid != $param['uid'])){
                    $data['uid'] = $param['uid'];
                }
            }
            WorkstarGuest::apps()->where(['id' => $param['id']])->update($data);
        }
        return enjson(200);
    }

    //客户的工单
    public function task(){
        $param = $this->request->param(['id','type' => 0]);
        $condition[] = ['guest_id','=',$param['id']];
        switch ($param['type']) {
            case 0: //待接单
                $condition[] = ['type','=',0];
                break;
            case 1: //已接单
                $condition[] = ['type','=',1];
                break;
            case 2: //待结算
                $condition[] = ['type','=',2];
                break;
            case 3: //待评价
                $condition[] = ['type','=',3];
                break;
            case 4: //已完成
                $condition[] = ['type','=',4];
                break;
            default: //所有未完成的工单
                $condition[] = ['type','<=',2];
                break;
        }
        $rel = WorkstarTask::apps()->append(['statetext'])->where($condition)
            ->field('id,is_lock,type,pay_type,keep,order_no,product_model,product_name,accept_time,sign_time,create_time')
            ->page($this->page,10)
            ->order('id desc')
            ->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }
}