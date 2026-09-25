<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @api 产品管理
 */
namespace app\workstar\api\v1_0;
use base\ApiController;
use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarFittings;
use app\workstar\model\WorkstarFittingsBill;
use app\workstar\model\WorkstarItems;
use app\workstar\model\WorkstarMethod;
use app\workstar\model\WorkstarProcess;
use app\workstar\model\WorkstarTask;

class Task extends ApiController{

    //访问控制
    protected $middlewares = ['app\workstar\middleware\Engineer' => ['except' => ['detail','process']]];
    protected $acl    = ['index','engineer','process','guestList','userCount','taskCount','fittingCount','getTask','transferTask','cancelTask','clickSign','finishTask','clickDoPay'];
    //访问类型
    protected $method = ['getTask' => 'post','transferTask' => 'post','cancelTask' => 'post','clickSign' => 'post','finishTask' => 'post','clickDoPay' => 'post'];
    //查询追加
    protected $append = ['statetext','reporttext','paytext','items','method'];
    //默认读取的字段
    protected $field  = 'id,is_lock,type,pay_type,keep,report_type,is_solve,items_ids,level,code,order_no,product_model,product_name,name,address,phone,price,accept_time,sign_time,create_time';
   
    //工单池
    public function index(){
        $param = $this->request->param(['type' => 0,'starttime','keyword']);
        $condition = [];
        switch ($param['type']) {
            case 0: //已接单
                $condition[] = ['type','=',0];
                break;
            case 1: //已接单
                $condition[] = ['type','=',1];
                break;
            case 2: //待结算
                $condition[] = ['type','=',2];
                break;
        }
        if(!empty($param['starttime'])){
            $condition[] = ['create_time','>=',strtotime($param['starttime'])];
        }
        $rel = WorkstarTask::apps()->where($condition)->append($this->append)->withSearch(['keyword'],['keyword' => $param['keyword']])->field($this->field)->page($this->page,10)->order('id desc')->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }
    //审单员
    public function verify(){
        $param = $this->request->param(['type' => 0,'starttime','keyword']);
        $condition[] = ['type','=',2];
        switch ($param['type']) {
            case 1:
                $condition[] = ['pay_type','=',4];
                $condition[] = ['keep','=',0];
                break;
            case 2: 
                $condition[] = ['pay_type','=',4];
                $condition[] = ['keep','=',1];
                break;
            case 3: 
                $condition[] = ['pay_type','=',4];
                $condition[] = ['keep','=',2];
                break;
            case 4: 
                $condition[] = ['pay_type','=',4];
                $condition[] = ['type','=',3];
                break; 
            case 0: 
                $condition[] = ['pay_type','=',0];
                break;
        }
        if(!empty($param['starttime'])){
            $condition[] = ['create_time','>=',strtotime($param['starttime'])];
        }
        $rel = WorkstarTask::apps()->where($condition)->append($this->append)->withSearch(['keyword'],['keyword' => $param['keyword']])->field($this->field)->page($this->page,10)->order('id desc')->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }
    //工程师
    public function engineer(){
        $param = $this->request->param(['type' => 0,'starttime','keyword']);
        $engineer = WorkstarEngineer::apps()->where(['uid' => $this->request->user->id])->field('id')->find();
        if(!$engineer){
            return enjson(204);
        }
        $condition[] = ['engineer_id','=',$engineer->id];
        switch ($param['type']) {
            case 0: //待处理
                $condition[] = ['type','=',1];
                break;
            case 1: //待结算
                $condition[] = ['type','=',2];
                break;
            case 2: //待评价
                $condition[] = ['type','=',3];
                break;
            case 3: //已完成
                $condition[] = ['type','=',4];
                break;
        }
        if(!empty($param['starttime'])){
            $condition[] = ['create_time','>=',strtotime($param['starttime'])];
        }
        $rel = WorkstarTask::apps()->append($this->append)->where($condition)->withSearch(['keyword'],['keyword' => $param['keyword']])->field($this->field)->page($this->page,10)->order('id desc')->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    } 
    //工单详情
    public function detail(int $id){
        $rel = WorkstarTask::apps()->with(['sale','coordination'])->append($this->append)->where(['id' => $id])->find();
        if(empty($rel)){
            return enjson(404);
        }
        return enjson(200,$rel);
    }
    //工单进程
    public function process(int $id){
        $rel  = WorkstarProcess::apps()->with(['engineer'])->where(['task_id' => $id])->order('id desc')->cursor();
        $data = [];
        foreach ($rel as $value) {
            $data[] = [
                'text' => $value->create_time,
                'desc' => (empty($value->engineer)?'':'['.$value->engineer->title.':'.$value->engineer->phone.']').$value->remarks.($value->reason?'(注:'.$value->reason.')':''),
            ];
        }
        return enjson(200,$data);
    } 
    //我的工单
    public function userCount(){
        $engineer = WorkstarEngineer::apps()->where(['uid' => $this->request->user->id])->field('id')->find();
        if(!$engineer){
            return enjson(204);
        }
        $modelTask = WorkstarTask::apps()->where(['engineer_id' => $engineer->id]);
        $list['all']   = $modelTask->count();
        $list['type1'] = $modelTask->where('type','=',1)->count();
        $list['type2'] = $modelTask->where('type','=',2)->count();
        $list['type3'] = $modelTask->where('type','>=',3)->count();
        return enjson(200,$list);
    }
    //工单池
    public function taskCount(){
        $list['type0'] = WorkstarTask::apps()->where(['type' => 0])->count();
        $list['type1'] = WorkstarTask::apps()->where(['type' => 1])->count();
        $list['type2'] = WorkstarTask::apps()->where(['type' => 2])->count();
        $list['type3'] = WorkstarTask::apps()->where(['type' => 3])->count();
        $list['type4'] = WorkstarTask::apps()->where(['type' => 4])->count();
        $list['all']   = WorkstarTask::apps()->count();
        return enjson(200,$list);
    }
    //审核单
    public function keepCount(){
        $list['keep0'] = WorkstarTask::apps()->where(['pay_type' => 4,'keep' => 0])->count();
        $list['keep1'] = WorkstarTask::apps()->where(['pay_type' => 4,'keep' => 1])->count();
        $list['keep2'] = WorkstarTask::apps()->where(['pay_type' => 4,'keep' => 2])->count();
        $list['keep3'] = WorkstarTask::apps()->where(['pay_type' => 4,'keep' => 3])->count();
        return enjson(200,$list);
    }    
    //备件管理
    public function fittingCount(){
        $engineer = WorkstarEngineer::apps()->where(['uid' => $this->request->user->id])->field('id')->find();
        $list['count'] = WorkstarFittings::apps()->count();
        $list['use']   = WorkstarFittingsBill::apps()->count();
        $list['iuse']  = $engineer?WorkstarFittingsBill::apps()->where(['engineer_id' => $engineer->id])->count():0;
        return enjson(200,$list);
    }
    //主动接单
    public function getTask(){
        $id           = $this->request->param('id/d'); 
        $method_id    = $this->request->param('method_id/d');
        $service_time = $this->request->param('service_time/s');
        $this->validate(['id' => $id,'method_id' => $method_id,'service_time' => $service_time],'Task.getTask');
        if(empty($id) && empty($method_id)){
            return enjson(403,'请选择工单和服务方式');
        }
        $engineer = WorkstarEngineer::apps()->where(['uid' => $this->request->user->id])->find();
        if(empty($engineer)){
            return enjson(403,'未找到工程师');
        }
        $method = WorkstarMethod::apps()->where(['id' => $method_id])->count();
        if(empty($method)){
            return enjson(403,'未找到你选择的服务方式');
        }
        $result = WorkstarTask::find($id);
        if(empty($result) || $result->is_lock >= 1){
            return enjson(403,'工单未找到或禁止服务');
        }
        if($result->type >= 1){
            return enjson(403,'无需重复接单');
        }
        $result->type         = 1;
        $result->is_sign      = 0;
        $result->engineer_id  = $engineer->id;
        $result->method_id    = $method_id;
        $result->service_time = $service_time?:time();
        $result->accept_type  = 2;
        $result->accept_time  = time();
        $result->update_time  = time();
        $result->save();
        WorkstarProcess::create([
            'apps_id'     => $this->request->apps->id,
            'task_id'     => $result->id,
            'engineer_id' => $engineer->id,
            'remarks'     => '自助接单',
        ]);
        return enjson(200);
    }
    //流转工单
    public function transferTask(){
        $param = [
            'id'           => $this->request->param('id/d'), 
            'method_id'    => $this->request->param('method_id/d'),
            'service_time' => $this->request->param('service_time/s'),
            'engineer_id'  => $this->request->param('engineer_id/d'),
            'level'        => $this->request->param('level/s'),
            'reason'       => $this->request->param('reason/s','')
        ];
        $this->validate($param,'Task.getTask');
        $engineer = WorkstarEngineer::apps()->where(['id' => $param['engineer_id']])->find();
        if(empty($engineer)){
            return enjson(403,'未找到工程师');
        }
        $method = WorkstarMethod::apps()->where(['id' => $param['method_id']])->count();
        if(empty($method)){
            return enjson(403,'未找到你选择的服务方式');
        }
        $result = WorkstarTask::find($param['id']);
        if(empty($result) || $result->is_lock >= 1){
            return enjson(403,'工单未找到或禁止服务');
        }
        if($result->type >= 2){
            return enjson(403,'已完成服务,禁止转移');
        }
        $result->type         = 1;
        $result->is_sign      = 0;
        $result->engineer_id  = $engineer->id;
        $result->method_id    = $param['method_id'];
        $result->service_time = $param['service_time']?:time();
        $result->level        = $param['level'];
        $result->accept_type  = 1;
        $result->accept_time  = time();
        $result->update_time  = time();
        $result->save();
        WorkstarProcess::create(['apps_id' => $this->request->apps->id,'task_id' => $result->id,'engineer_id' => $engineer->id,'remarks' => '指派或流转工单','reason' => $param['reason']]);
        return enjson(200);
    }
    //取消工单
    public function cancelTask(){
        $param = [
            'id'     => $this->request->param('id/d'), 
            'reason' => $this->request->param('reason/s','')
        ];
        $this->validate($param,'Task.cancelTask');
        $engineer = WorkstarEngineer::apps()->where(['uid' => $this->request->user->id])->find();
        if(empty($engineer)){
            return enjson(403,'未找到工程师');
        }
        $result = WorkstarTask::find($param['id']);
        if(empty($result) || $result->is_lock >= 1){
            return enjson(403,'工单未找到或禁止服务');
        }
        if($result->type >= 2){
            return enjson(403,'待结算工单,禁止取消');
        }
        $result->type     = 5;
        $result->is_lock  = 1;
        $result->update_time  = time();
        $result->save();
        WorkstarProcess::create(['apps_id' => $this->request->apps->id,'task_id' => $result->id,'engineer_id' => $engineer->id,'remarks' => '工单取消服务','reason' => $param['reason']]);
        return enjson(200);
    }
    //工作签到
    public function clickSign(){
        $param = [
            'id'        => $this->request->param('id/d'), 
            'longitude' => $this->request->param('longitude/s'),
            'latitude'  => $this->request->param('latitude/s')
        ];
        $this->validate($param,'Task.clickSign');
        $engineer = WorkstarEngineer::apps()->where(['uid' => $this->request->user->id])->find();
        if(empty($engineer)){
            return enjson(403,'未找到工程师');
        }
        $result = WorkstarTask::find($param['id']);
        if(empty($result) || $result->is_lock >= 1){
            return enjson(403,'工单未找到或禁止服务');
        }
        if($result->is_sign || $result->type >= 2){
            return enjson(403,'工单已签到,禁止重复签到');
        }
        $result->sign_longitude  = $param['longitude'];
        $result->sign_latitude   = $param['latitude'];
        $result->is_sign         = 1;
        $result->is_solve        = 0;
        $result->sign_time       = time();
        $result->update_time     = time();
        $result->save();
        WorkstarProcess::create(['apps_id' => $this->request->apps->id,'task_id' => $result->id,'engineer_id' => $engineer->id,'remarks' => '服务签到']);
        return enjson(200);
    }
    //完成工单
    public function finishTask(){
        $param = [
            'id'              => $this->request->param('id/d'), 
            'is_solve'        => $this->request->param('is_solve/d',0), 
            'coordination_id' => $this->request->param('coordination_id/d',0),
            'real_question'   => $this->request->param('real_question/s'),
            'solution'        => $this->request->param('solution/s'),
            'method_id'       => $this->request->param('method_id/d',0),
            'discount_price'  => $this->request->param('discount_price/d',0),
            'fitting'         => $this->request->param('fitting/s','','htmlspecialchars_decode'),
            'items_ids'       => $this->request->param('items_ids/s','','htmlspecialchars_decode'),
            'finish_image'    => $this->request->param('images/s')
        ];
        if($param['is_solve']){
            $this->validate($param,'Task.solveTask');
        }else{
            $this->validate($param,'Task.finishTask');
            $param['fitting']      = empty($param['fitting'])?[]:json_decode($param['fitting'],true);
            $param['items_ids']    = empty($param['items_ids'])?[]:json_decode($param['items_ids'],true);
            $param['finish_image'] = empty($param['finish_image'])?[]:[$param['finish_image']];
        }
        $engineer = WorkstarEngineer::apps()->uid()->find();
        if(empty($engineer)){
            return enjson(403,'未找到工程师');
        }
        $result = WorkstarTask::find($param['id']);
        if(empty($result) || $result->is_lock >= 1){
            return enjson(403,'工单未找到或禁止服务');
        }
        if(!$result->is_sign){
            return enjson(403,'工单未签到,禁止操作完成');
        }
        if($result->type >= 2){
            return enjson(403,'已完成服务,无需重复操作');
        }
        //未解决的工单
        if($param['is_solve']){
            $result->type        = 1;
            $result->is_solve    = 1;
            $result->is_sign     = 0;
            $result->real_question  = $param['real_question'];
            $result->solution       = $param['solution'];
            $result->update_time    = time();
            $result->save();
            WorkstarProcess::create(['apps_id' => $this->request->apps->id,'task_id' => $result->id,'engineer_id' => $engineer->id,'remarks' => '工单未解决','reason' =>$param['solution']]);
            return enjson(200);
        }
        //价格计算
        $fitting_price  = 0;
        $fittingsbill   = [];
        foreach ($param['fitting'] as $value) {
            if($value['id']){
                $fitting = WorkstarFittings::where(['id' => $value['id']])->find();
                if($fitting){
                    $fittingsbill[] = [
                        'apps_id'     => $this->request->apps->id,
                        'fittings_id' => $fitting->id,
                        'engineer_id' => $engineer->id,
                        'guest_id'    => $result->guest_id,
                        'num'         => $value['num'],
                        'price'       => $fitting->price,
                        'amount'      => money($fitting->price * $value['num']),
                        'order_cache' => $fitting->toArray(),
                        'create_time' => time()
                    ];
                    $fitting_price += $fitting->price * $value['num'];
                }
            }
        }
        $items_price  = 0;
        if(!empty($param['items_ids'])){
            $items = WorkstarItems::where(['id' => $param['items_ids']])->column('price');
            $items_price = array_sum($items);
        }
        if(($fitting_price+$items_price) < $param['discount_price'] || $param['discount_price'] < 0){
            return enjson(403,'优惠金额超出额度');
        }
        $result->coordination_id = $param['coordination_id'];
        $result->real_question   = $param['real_question'];
        $result->solution        = $param['solution'];
        $result->fitting         = $param['fitting'];
        $result->items_ids       = $param['items_ids'];
        $result->finish_time     = time();
        $result->finish_image    = $param['finish_image'];
        $result->method_id       = $param['method_id'];
        $result->discount_price  = $param['discount_price'];
        $result->items_price     = money($items_price);
        $result->fitting_price   = money($fitting_price);
        $result->price           = money($fitting_price+$items_price-$param['discount_price']);
        if($result->price <= 0){
            $result->type        = 3;
            $result->pay_type    = 4;
            $result->keep        = 4;
            $result->transaction_id  = 'HUAI'.uuid();;
        }else{
            $result->type        = 2;
        }
        $result->update_time     = time();
        $result->is_solve        = 0;
        $result->minute          = floor((time()-$result->getData('sign_time'))/60);
        $result->save();
        WorkstarProcess::create(['apps_id' => $this->request->apps->id,'task_id' => $result->id,'engineer_id' => $engineer->id,'remarks' => '完成工单']);
        //备件使用记录
        if(!empty($fittingsbill)){
            $ary['task_id'] = $result->id;
            array_walk($fittingsbill,function(mixed &$value, mixed $key, mixed $ary){
                $value = array_merge($value,$ary);
            },$ary);
            WorkstarFittingsBill::insertAll($fittingsbill);
        }
        return enjson(200);
    }
    //完成结算(审单)
    public function clickDoPay(){
        $param = [
            'id'       => $this->request->param('id/d'), 
            'pay_type' => $this->request->param('pay_type/d'),
            'keep'     => $this->request->param('keep/d',0),
        ];
        $this->validate($param,'Task.clickDoPay');
        $engineer = WorkstarEngineer::apps()->uid()->find();
        if(empty($engineer)){
            return enjson(403,'未找到工程师');
        }
        if($param['pay_type'] == 4 && $engineer->level <= 1){
            return enjson(403,'你无权进行(免单/欠款/坏账)等操作');
        }
        $result = WorkstarTask::find($param['id']);
        if(empty($result) || $result->is_lock >= 1){
            return enjson(403,'工单未找到或禁止服务');
        }
        if(!$result->is_sign){
            return enjson(403,'工单未签到,禁止操作完成');
        }
        if($result->type >= 3){
            return enjson(403,'已完成服务,无需重复操作');
        }
        if($param['pay_type'] == 4){
            $result->keep  = $param['keep'];
            switch ($result->keep) {
                case 1:
                    $result->type            = 3;
                    $result->transaction_id  = 'MD'.uuid();
                    $remarks = '免单';
                    break;
                case 2:
                    $result->type            = 2;
                    $result->transaction_id  = 'QK'.uuid();
                    $remarks = '欠款';
                    break;
                case 3:
                    $result->type            = 2;
                    $result->transaction_id  = 'HZ'.uuid();
                    $remarks = '坏账';
                    break;
                default:
                    $result->type            = 3;
                    $result->transaction_id  = 'JZ'.uuid();
                    $remarks = '记账';
                    break;
            }
        }else{
            switch ($param['pay_type']) {
                case 2:
                    $remarks = '现金付款(其它收款渠道)';
                    $result->transaction_id  = 'XJ'.uuid();;
                    break;
                case 3:
                    $remarks = '工程师代收(结算给工程师)';
                    $result->transaction_id  = 'DS'.uuid();;
                    break;
            }
            $result->type = 3;
        }
        $result->pay_type = $param['pay_type'];
        $result->save();
        WorkstarProcess::create(['apps_id' => $this->request->apps->id,'task_id' => $result->id,'engineer_id' => $engineer->id,'remarks' => $remarks]);
        return enjson(200);
    }
}