<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @api  产品管理
 */
namespace app\workstar\api\v1;
use app\common\Api;
use app\common\model\SystemUser;
use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarFittings;
use app\workstar\model\WorkstarFittingsBill;
use app\workstar\model\WorkstarItems;
use app\workstar\model\WorkstarMethod;
use app\workstar\model\WorkstarProcess;
use app\workstar\model\WorkstarTask;
use app\workstar\model\WorkstarGuest;
use app\workstar\model\WorkstarProduct;
use app\workstar\model\WorkstarSale;
use think\facade\Log;

class Task extends Api{

    //登录的用户才允许访问
    protected $middleware = [ 'apiAuth' => ['except' => ['info']],'api' => ['only' => ['info']]];


    /**
     * 工单列表
     */
    public function index(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        $param = $this->request->only(['keyword' => '','page','type','keep','pay_type','engineer_id','starttime','endtime']);
        $condition = [];
        if(isset($param['type']) && $param['type'] !== NULL){
            $condition[]   = ['type','in',$param['type']];
        }
        if (!empty($param['keep'])) {
            $condition[]   = ['keep','=',$param['keep']];
        }
        if (!empty($param['pay_type'])) {
            $condition[]   = ['pay_type','=',$param['pay_type']];
            $condition[]   = ['keep','=',0];
        }
        if (!empty($param['engineer_id'])) {
            $condition[]   = ['engineer_id','=',$param['engineer_id']];
        }
        if(!empty($param['starttime'])){
            $condition[] = ['create_time','>=',$param['starttime']];
        }
        if(!empty($param['endtime'])){
            $condition[] = ['create_time','<=',$param['endtime']];
        }
        app('api')->apiSign($param);
        $rel = WorkstarTask::app()->where($condition)->append(['typetext','statetext'])->withSearch(['keyword'],['keyword' => $param['keyword']])->order('id desc')->page($this->page,10)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }


    /**
     * 最近工单流转
     */
    public function process(){
        app('api')->apiSign();
        $rel = WorkstarTask::app()->with(['process','sale'])->append(['typetext','statetext','items'])->order('id desc')->limit(1)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    /**
     * 工单池统计
     */
    public function taskCount(){
        $guest_id = $this->request->param('guest_id/d');
        app('api')->apiSign(['guest_id' => $guest_id]);
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        $condition = [];
        if(empty($guest_id)){
            $condition[]   = ['engineer_id','=',$this->request->user->id];
        }else{
            $condition[]   = ['guest_id','=',$guest_id];
        }
        $list['type_1'] = WorkstarTask::app()->where($condition)->where(['type' => -1])->count();
        $list['type0']  = WorkstarTask::app()->where($condition)->where(['type' => 0])->count();
        $list['type1']  = WorkstarTask::app()->where($condition)->where(['type' => 1])->count();
        $list['type2']  = WorkstarTask::app()->where($condition)->where(['type' => 2])->count();
        $list['type3']  = WorkstarTask::app()->where($condition)->where(['type' => 3])->count();
        $list['type4']  = WorkstarTask::app()->where($condition)->where(['type' => 4])->count();
        $list['type5']  = WorkstarTask::app()->where($condition)->where(['type' => 5])->count();
        return enjson(200,$list);
    }


    /**
     * 工程师工单统计或客户工单统计
     */
    public function userCount(){
        $guest_id = $this->request->param('guest_id/d');
        app('api')->apiSign(['guest_id' => $guest_id]);
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        if(empty($guest_id)){
            $condition[]   = ['engineer_id','=',$this->request->user->id];
        }else{
            $condition[]   = ['guest_id','=',$guest_id];
        }
        $list['count']  = WorkstarTask::app()->where($condition)->count();
        $list['type_1'] = WorkstarTask::app()->where($condition)->where('type', '<', 5)->count();
        $list['type_2'] = WorkstarTask::app()->where($condition)->where('type', '=', 2)->count();
        $list['type_3'] = WorkstarTask::app()->where($condition)->where('type', '=', 5)->count();
        return enjson(200,$list);
    }

    /**
     * 工程师查看用户的工单
     */
    public function userList(){
        $param = $this->request->only(['keyword' => '','type','guest_id','page']);
        app('api')->apiSign($param);
        //判断是否工程师
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        $condition = [];
        if (!empty($param['type'])) {
            $condition[]   = ['type','=',intval($param['type'])];
        }
        if(empty($param['guest_id'])){
            $condition[] = ['engineer_id','=',$this->request->user->id];
        }else{
            $condition[] = ['guest_id','=',intval($param['guest_id'])];
        }
        $rel = WorkstarTask::app()->where($condition)->append(['typetext','statetext','items','paytext','leveltext','reporttext'])->withSearch(['name'],['name' => $param['keyword']])->order('id desc')->page($this->page,10)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }

    /**
     * 用户查找自己的工单
     */
    public function myTask(){
        $param['type']    = $this->request->param('type/d',0);
        $param['page']    = $this->request->param('page/d');
        $param['keyword'] = $this->request->param('keyword/s');
        app('api')->apiSign($param);
        $condition[] = ['uid','=',$this->request->user->id];
        switch ($param['type']) {
            case 1:
                $condition[]   = ['type','in','1,2'];
                break;
            case 2: //待结算
                $condition[] = ['type','<=',3];
                break;
            case 3: //待评价
                $condition[] = ['type','=',4];
                break;
            case 4: //已完成
                $condition[] = ['type','=',5];
                break;
            case 5: //所有未完成的工单
                $condition[] = ['type','<',5];
                break;
            default:
                $condition[] = ['type','<=',0];
                break;
        }
        $rel = WorkstarTask::app()->where($condition)->append(['typetext','statetext','items','paytext','leveltext','reporttext'])->withSearch(['name'],['name' => $param['keyword']])->order('id desc')->page($this->page,10)->select();
        return enjson($rel->isEmpty()?204:200,$rel);
    }


    /**
     * 工单详情
     */
    public function info(){
        $condition = [];
        $param['id']       = $this->request->param('id/d');
        $param['order_no'] = $this->request->param('order_no/s');
        app('api')->apiSign($param);
        if (!empty($param['id'])) {
            $condition['id']   = $param['id'];
        }
        if (!empty($param['order_no'])) {
            $condition['order_no'] = $param['order_no'];
        }
        $rel = WorkstarTask::app()->with(['process','sale','method'])->append(['typetext','statetext','items','paytext','leveltext','reporttext'])->where($condition)->find();
        if(empty($rel)){
            return enjson(404);
        }
        //自己的工单
        if($rel->uid == $this->request->user->id){
            return enjson(200,$rel);
        }
        if($rel->is_lock > 0){
            return enjson(404,'工单已锁定');
        }
        return enjson(200,$rel);
    }

    /**
     * 添加报修订单
     */
    public function edit(){
        if(IS_POST){
            $data = [
                'name'           => $this->request->param('name/s'), //姓名
                'address'        => $this->request->param('address/s'), //地址
                'phone'          => $this->request->param('phone/s'),//手机号
                'sale_id'        => $this->request->param('sale_id/d'),//客户产品ID
                'product_id'     => $this->request->param('product_id/d'),//产品id
                'product_name'   => $this->request->param('product_name/s'),//产品名称
                'product_model'  => $this->request->param('product_model/s'),//产品型号
                'question'       => $this->request->param('question/s'),//故障描述
                'audio'          => $this->request->param('audio/s'),//录音
                'image'          => $this->request->param('image/s'),//图片
                'video'          => $this->request->param('video/s'),//图片
            ];
            $this->validate($data,'Task.edit');
            app('api')->apiSign($data);
            $info = WorkstarTask::app()->uid()->where('type','<',4)->find();
            if($info){
                return enjson(403,'还有未完成的工单');
            }
            $info = WorkstarTask::app()->uid()->where(['pay_type' => 3])->where('keep','<',2)->find();
            if($info){
                return enjson(403,'还有未付款的工单');
            }
            $order_no = order_no($this->request->user->invite_code);  //工单号
            //判断是否客户
            $guest = WorkstarGuest::app()->uid()->find();
            $data['guest_id'] = $guest->id ?? 0;
            //读取产品信息
            if(empty($data['sale_id']) == false && empty($guest) == false){
                $rel = WorkstarSale::app()->where(['id' => $data['sale_id'],'guest_id' => $guest->id])->find();
                if(empty($rel)){
                    return enjson(403,'未找到你的产品信息');
                }
                $data['code']       = $rel->code;
                $data['product_id'] = $rel->product_id;
            }else{
                if(empty($data['product_id'])){
                    return enjson(403,'报修产品必须选择');
                }
                $rel = WorkstarProduct::app()->where(['id' => $data['product_id']])->find();
                if(empty($rel)){
                    return enjson(403,'未找到产品信息');
                }
                $data['product_id'] = $rel->id;
                $data['code']       = order_no('TEMP');
                if($data['guest_id'] > 0){
                    $sale = WorkstarSale::app()->where(['guest_id' => $data['guest_id'],'product_id' => $rel->id])->find();
                    if(!empty($sale)){
                        $data['sale_id'] = $sale->id;
                        $data['code']    = $sale->code;
                    }
                }
            }
            $data['report_type']       = 1;
            $data['order_no']          = $order_no;
            $data['member_miniapp_id'] = $this->request->weapp->id;
            $data['uid']               = $this->request->user->id;
            $result = WorkstarTask::create($data);
            if($result){
                WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $result->id,'engineer_id' => 0,'remarks' => '创建工单']);
                return enjson(301,'工单创建成功',['url' => '/packageUser/task/detail?order_no='.$order_no]);
            }
            return enjson(403,'工单创建失败');
        }
    }

    //删除
    public function delete(int $id){
        app('api')->apiSign(['id' => $id]);
        $result = WorkstarTask::app()->where(['id' => $id])->delete();
        return enjson($result?200:403,'操作成功');
    }

    //评价
    public function evaluate(){
        $param['id']           = $this->request->param('id/d', 0); //订单id
        $param['rate']         = $this->request->param('rate/d', 0); //评分
        $param['rate_remarks'] = $this->request->param('rate_remarks/s', ''); //备注
        $param['anonymous']    = $this->request->param('anonymous/d', 0); //匿名
        app('api')->apiSign($param);
        $result = WorkstarTask::app()->where(['id' =>  $param['id'],'type' => 4])->append(['typetext'])->find();
        if($result && $result->uid == $this->request->user->id){
            $result->rate = $param['rate'];
            $result->type = 5;
            $result->anonymous = $param['anonymous'];
            $result->rate_remarks = $param['rate_remarks'];
            $result->save();
            WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $param['id'],'engineer_id' => $result->engineer_id,'remarks' => '用户已评价','create_time' => time()]);
            $info = WorkstarTask::app()->field('*,(sum(rate)/(count(id) * 5))  as rates')->where(['engineer_id' => $result->engineer_id])->where(['type' => 5])->find();
            if($info){
                WorkstarEngineer::where(['uid' => $result->engineer_id])->update(['star' => $info->rates]);
            }
            return enjson(200,'操作成功');
        }
        return enjson(403,'操作失败');
    }

    //用户支付
    public function userPay(){
        $param['id'] = $this->request->param('id/d', 0); //订单id
        app('api')->apiSign($param);
        $result = WorkstarTask::app()->where(['id' => $param['id'],'type' => 3,'pay_type' => 1])->where('keep','<>',1)->where('keep','<>',2)->find();
        if(empty($result)){
            $result = WorkstarTask::app()->where(['id' => $param['id'],'keep' => 1,'pay_type' => 3])->find();
        }
        if(empty($result)){
            return enjson(403,'未找到订单');
        }
        $res = app('wechat')->notifyUrl(api('api/v1/workstar/notify/index/app/'.$this->request->weapp->id))
            ->orderNo($result->order_no)
            ->amount(empty($result->price) ? 0.01 : $result->price)
            ->body('工单支付')
            ->openid($this->request->user->miniapp_uid)
            ->payment();
        return enjson(200,$res);
    }

    /**
     * 修改状态
     * 0待分配 -1已分配 1已接单 2进行中 3待结算 4待评价 5已完成
     */
    public function state(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        $param['id']                   = $this->request->param('id/d', 0); //订单id
        $param['state']                = $this->request->param('state/d'); //紧急程度
        $param['is_solve']             = $this->request->param('is_solve/d'); //是否处理
        $param['type']                 = $this->request->param('type/d'); //1接单 2转派或派单 3签到 4完成 5支付
        $param['service_id']           = $this->request->param('service_id/s'); //服务类型
        $param['method_id']            = $this->request->param('method_id/d'); //服务类型
        $param['service_time']         = $this->request->param('service_time/s'); //上门服务时间
        $param['solve_time']           = $this->request->param('solve_time/s'); //预计完成时间
        $param['user_id']              = $this->request->param('user_id/d'); //转派用户id
        $param['coordination']         = $this->request->param('coordination/d'); //协同人
        $param['coordination_remarks'] = $this->request->param('coordination_remarks/s'); //协同人
        $param['remarks']              = $this->request->param('remarks/s'); //备注
        $param['finish_remarks']       = $this->request->param('finish_remarks/s'); //备注
        $param['real_question']        = $this->request->param('real_question/s'); //真实问题
        $param['programme']            = $this->request->param('programme/s'); //解决方案
        $param['fitting']              = $this->request->param('fitting/s', '', 'htmlspecialchars_decode'); //备件
        $param['discount_price']       = $this->request->param('discount_price/s'); //优惠
        $param['pay_type']             = $this->request->param('pay_type/s'); //支付方式 1线上 2现金 3欠款
        $param['cancel_remarks']       = $this->request->param('cancel_remarks/s'); //工程师取消原因
        $param['sign_image']           = $this->request->param('sign_image/s'); //签到图片
        $param['finish_image']         = $this->request->param('finish_image/s'); //完成图片
        $param['unsolve_remarks']      = $this->request->param('unsolve_remarks/s'); //未处理原因
        app('api')->apiSign($param);
        $engineer = WorkstarEngineer::app()->where(['uid' => $this->request->user->id])->find();
        if(empty($engineer)){
            return enjson(403,'未找到工程师');
        }
        switch ($param['type']){
            case 1 : //1接单
                $result = WorkstarTask::app()->where(['id' => $param['id']])->find();
                if($result->type == 0 || $result->type == -1){
                    $result->accept_type  = $result->type == -1 ? 1 : 0;
                    $result->accept_time  = time();
                    $result->type         = 1;
                    $result->is_lock      = 0;
                    $result->update_time  = time();
                    $result->method_id    = $param['method_id'];
                    $result->service_time = $param['service_time'];
                    $result->engineer_id  = $this->request->user->id;
                    $result->service_id   = $param['service_id'];
                    $result->save();
                    WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $param['id'],'engineer_id' => $this->request->user->id,'remarks' => $engineer->occupation.'['.$engineer->title.']电话:'.$engineer->phone.'已接单','create_time' => time()]);
                    return enjson(200);
                }
                return enjson(404,'工单已被接受');
                break;
            case 2 : //2转派或派单
                $result = WorkstarTask::app()->where(['id' => $param['id']])->find();
                if($result->type < 3 && $result->type > -1){
                    if($result->type != 0 && $result->engineer_id != $this->request->user->id){
                        return enjson(204);
                    }
                    $user = WorkstarEngineer::app()->where(['uid' => $param['user_id']])->find();
                    if($user){
                        $result->type = -1;
                        $result->state = $param['state'];
                        $result->update_time = time();
                        $result->engineer_id = $param['user_id'];
                        $result->save();
                        WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $param['id'],'engineer_id' => $param['user_id'],'remarks' => $user->occupation.'['.$user->title.']电话:'.$user->phone.'已被分配','reason' => $param['remarks'],'create_time' => time()]);
                        return enjson(200);
                    }
                }
                return enjson(204);
                break;
            case 3 : //3签到
                $result = WorkstarTask::app()->where(['id' => $param['id'],'engineer_id' => $this->request->user->id,'type' => 1])->find();
                if($result){
                    WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $param['id'],'engineer_id' => $this->request->user->id,'remarks' => $engineer->occupation.'['.$engineer->title.']'.'报修工单已签到','create_time' => time()]);
                    $result->type        = 2;
                    $result->solve_time  = $param['solve_time'];
                    $result->update_time = time();
                    $result->sign_time   = time();
                    $result->sign_image  = $param['sign_image'];
                    $result->save();
                    return enjson(200);
                }
                return enjson(204);
                break;
            case 4 : //4完成
                $result = WorkstarTask::app()->where(['id' => $param['id'],'engineer_id' => $this->request->user->id,'type' => 2])->find();
                if($result){
                    if(time() > $result->solve_time && empty($param['finish_remarks'])){
                        return enjson(204);
                    }
                    $price = 0;
                    $service_price = 0;
                    if($param['fitting']){
                        $list = json_decode($param['fitting']);
                        foreach ($list as $l){
                            $fitting = WorkstarFittings::where(['member_miniapp_id' => $this->request->weapp->id,'id' => $l->id])->find();
                            if($fitting){
                                $price += $fitting->price * $l->num;
                                WorkstarFittingsBill::create(['member_miniapp_id' => $this->request->weapp->id,'task_id' =>  $param['id'],'engineer_id' => $this->request->user->id,'fittings_id' => $fitting->id,'num' => $l->num,'price' => $fitting->price,'amount' => $fitting->price * $l->num,'order_cache' => $param['fitting'],'create_time' => time()]);
                            }
                        }
                    }
                    $service_ids = explode(',',$param['service_id']);
                    foreach ($service_ids as $id){
                        $serviceInfo = WorkstarItems::app()->where(['id' => $id])->find();
                        if($serviceInfo){
                            $service_price += $serviceInfo->price;
                        }
                    }
                    $result->type                 = 3;
                    $result->programme            = $param['programme'];
                    $result->is_solve             = $param['is_solve'];
                    $result->unsolve_remarks      = $param['unsolve_remarks'];
                    $result->finish_remarks       = $param['finish_remarks'];
                    $result->real_question        = $param['real_question'];
                    $result->fitting              = $param['fitting'];
                    $result->discount_price       = $param['discount_price'];
                    $result->coordination         = $param['coordination'];
                    $result->service_id           = $param['service_id'];
                    $result->method_id            = $param['method_id'];
                    $result->coordination_remarks = $param['coordination_remarks'];
                    $result->fitting_price        = $price;
                    $result->finish_image         = $param['finish_image'];
                    $result->service_price = $service_price;
                    $result->price         = $service_price + $price - ($result->discount_price ?? 0);
                    $result->update_time   = time();
                    WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $param['id'],'engineer_id' => $this->request->user->id,'remarks' => $engineer->occupation.'['.$engineer->title.']'.'完成服务,请客户确认工单,并支付费用','create_time' => time()]);
                    if(empty($result->price)){
                        $result->type = 4;
                        $result->pay_type = 2;
                    }
                    $itemList = WorkstarItems::app()->where('id','in',$result->service_id)->select();
                    $result->hour = round((time() - $result->sign_time)/60,2);
                    $hour = 0;
                    $point = 0;
                    foreach ($itemList as $item){
                        if(!empty($item->hour)){
                            $hour += $item->hour;
                            $point += $item->point;
                        }
                    }
                    $result->efficiency = empty($hour) ? 0 : round($hour / $result->hour,2);
                    $result->point      = round($point * $result->method->ratio * $result->efficiency,2);
                    $result->save();
                    return enjson(200);
                }
                return enjson(204);
                break;
            case 5 : //5修改支付方式
                $result = WorkstarTask::app()->where(['id' => $param['id'],'engineer_id' => $this->request->user->id,'type' => 3])->find();
                if($result){
                    switch ($param['pay_type']){
                        case 1 :
                            $result->pay_type = 1;
                            WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $param['id'],'engineer_id' => $this->request->user->id,'remarks' => $engineer->occupation.'['.$engineer->title.']'.'用户线上待支付','create_time' => time()]);
                            break;
                        case 2 :
                            $result->pay_type = 2;
                            $result->type = 4;
                            WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $param['id'],'engineer_id' => $this->request->user->id,'remarks' => $engineer->occupation.'['.$engineer->title.']'.'用户现金支付费用','create_time' => time()]);
                            break;
                        case 3 :
                            $result->pay_type = 3;
                            $result->type = 4;
                            WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $param['id'],'engineer_id' => $this->request->user->id,'remarks' => $engineer->occupation.'['.$engineer->title.']'.'用户暂欠相关费用','create_time' => time()]);
                            break;
                    }
                    $result->save();
                    return enjson(200);
                }
                return enjson(204);
                break;
            case 6 : //6取消接单
                $result = WorkstarTask::app()->where(['id' => $param['id'],'engineer_id' => $this->request->user->id])->where('type','<',2)->find();
                if($result){
                    WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $param['id'],'engineer_id' => $this->request->user->id,'remarks' => $engineer->occupation.'['.$engineer->title.']'.'工程师已取消接单:'.$param['cancel_remarks'],'create_time' => time()]);
                    $result->type = 0;
                    $result->engineer_id = 0;
                    $result->save();
                    return enjson(200);
                }
            return enjson(204);
            break;
            case 7 : //7锁定工单
                $result = WorkstarTask::app()->where(['id' => $param['id']])->where('type','<', 1)->find();
                if($result){
                    $result->is_lock = $result->is_lock ? 0 : 1;
                    $result->save();
                    return enjson(200);
                }
                return enjson(204);
                break;
        }
    }

    /**
     * 服务统计
     */
    public function serviceCount(){
        $condition = [];
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        $param = $this->request->only(['state','starttime','endtime']);
        if($param['starttime']){
            $condition[] = ['create_time','>=',$param['starttime']];
        }
        if($param['endtime']){
            $condition[] = ['create_time','<=',$param['endtime']];
        }
        $where = 'where';
        $create_time = 'create_time';
        if ($param['state'] == 1) {
            $where = 'whereWeek';
        }else if($param['state'] == 2){
            $where = 'whereMonth';
        }
        app('api')->apiSign($param);
        $count1 = WorkstarTask::app()->where($condition)->$where(empty($param['starttime']) ? $create_time : [])->where('type','>',3)->where('pay_type', '<>' , 3)->where('keep','=',0)->sum('price');
        $count2 = WorkstarTask::app()->where($condition)->$where(empty($param['starttime']) ? $create_time : [])->where('type','>',3)->where('pay_type', '=' , 3)->where('keep','=',3)->sum('price');
        $list['complete'] =$count1 + $count2;
        $list['line']  = WorkstarTask::app()->where($condition)->$where(empty($param['starttime']) ? $create_time : [])->where(['pay_type' => 1])->where('type','>',3)->sum('price');
        $list['cash']  = WorkstarTask::app()->where($condition)->$where(empty($param['starttime']) ? $create_time : [])->where(['type' => 2])->sum('price');
        $list['incomplete']  = WorkstarTask::app()->where($condition)->where(['type' => 3])->sum('price');

        $list['complete_count']  = WorkstarTask::app()->where($condition)->$where(empty($param['starttime']) ? $create_time : [])->where(['type' => 5])->count();
        $list['incomplete_count']  = WorkstarTask::app()->where($condition)->$where(empty($param['starttime']) ? $create_time : [])->where('type' ,'<=', 5)->count();
        $list['price']  = WorkstarTask::app()->where($condition)->$where(empty($param['starttime']) ? $create_time : [])->where(['type' => 5])->sum('price') / (empty($list['complete_count']) ? 1 : $list['complete_count']);
        return enjson(200,$list);
    }


    /**
     * 人员统计
     */
    public function engineerCount(){
        $condition = [];
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        $param = $this->request->only(['starttime','endtime']);
        if($param['starttime']){
            $condition[] = ['create_time','>=',$param['starttime']];
        }
        if($param['endtime']){
            $condition[] = ['create_time','<=',$param['endtime']];
        }
        app('api')->apiSign($param);
        $list['complete'] = WorkstarTask::app()->with([
            'engineer' => function($query){
                $query->field('*')->hidden(['id']);
            },'engineerUser' => function($query){
                $query->field('id,face')->hidden(['id']);
            }])->field('*,count(id) as num')->where($condition)->where(['type' => 5])->group('engineer_id')->order('num desc')->select();
        foreach ($list['complete'] as $key => $info){
            $list['complete'][$key]['unum'] = WorkstarTask::app()->where($condition)->where(['engineer_id' => $info['engineer_id']])->where('type','<',4)->count();
        }
        $list['income'] = WorkstarTask::app()->with(
            [
            'engineer' => function ($query){
                $query->field('*')->hidden(['id']);
            },
            'engineerUser' => function($query){
                $query->field('id,face')->hidden(['id']);
            }
            ])->field('*,sum(price) as income')->where($condition)->where('type' ,'>', 3)->group('engineer_id')->order('income desc')->select();
        $list['rate'] = WorkstarTask::app()->with(
            [
            'engineer' => function ($query){
                $query->field('*')->hidden(['id']);
            },
            'engineerUser' => function ($query){
                $query->field('id,face')->hidden(['id']);
            }
            ])->field('*,(sum(rate)/(count(id) * 5))  as rates')->where($condition)->where(['type' => 5])->group('engineer_id')->order('rates desc')->select();
        return enjson(200,$list);
    }

    /**
     * 备件管理
     */
    public function fittingCount(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        $list['count'] = WorkstarFittings::app()->count();
        $list['use'] = WorkstarFittingsBill::app()->count();
        $list['my_use'] = WorkstarFittingsBill::app()->where(['engineer_id' => $this->request->user->id])->count();
        return enjson(200,$list);
    }


    /**
     * 服务运营
     */
    public function operateCount(){
        $condition = [];
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        $param = $this->request->only(['starttime','endtime']);
        if($param['starttime']){
            $condition[] = ['create_time','>=',$param['starttime']];
        }
        if($param['endtime']){
            $condition[] = ['create_time','<=',$param['endtime']];
        }
        app('api')->apiSign($param);
        $list['types_0'] = WorkstarGuest::where(['types' => 0])->count();
        $list['types_1'] = WorkstarGuest::where(['types' => 1])->where($condition)->count();
        $list['types_2'] = WorkstarGuest::where(['types' => 2])->where($condition)->count();

        $list['pay_type_1'] = WorkstarTask::where(['pay_type' => 1])->where($condition)->count();
        $list['pay_type_2'] = WorkstarTask::where(['pay_type' => 2])->where($condition)->count();
        $list['pay_type_3'] = WorkstarTask::where(['pay_type' => 3])->where($condition)->count();

        $list['complete']   = WorkstarTask::where('type', '<', 5)->where($condition)->count();
        $list['progress']   = WorkstarTask::where(['type' => 2])->where($condition)->count();
        $list['incomplete'] = WorkstarTask::where(['type' => 5])->where($condition)->count();

        $list['bad']      = WorkstarTask::where('rate', '<', 3)->where('rate', '>', 0)->where($condition)->count();
        $list['commonly'] = WorkstarTask::where(['type' => 3])->where($condition)->count();
        $list['good']     = WorkstarTask::where('rate', '>', 3)->where($condition)->count();
        return enjson(200,$list);
    }


    //修改支付方式
    public function payState(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,2)){
            return enjson(403,'必须审单员以上权限');
        }
        $id = $this->request->param('id');
        $keep = $this->request->param('keep');
        app('api')->apiSign(['id' => $id,'keep' => $keep]);

        if($keep){
            $result = WorkstarTask::app()->where(['id' => $id])->update(['keep' => $keep]);
        }else{
            $result = WorkstarTask::app()->where(['id' => $id])->update(['pay_type' => 3,'type' => 4]);
        }
        $info = WorkstarTask::app()->where(['id' => $id])->find();
        if($info){
            $process = WorkstarProcess::app()->where(['order_id' => $id,'remarks' => '管理员已处理'])->find();
            if(empty($process)){
                WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' => $id,'engineer_id' => $info->engineer_id,'remarks' => '管理员已处理','create_time' => time()]);
            }
        }
        return enjson($result ? 200 : 204);
    }


    /**
     * 用户工单数
     */
    public function userNum(){
        app('api')->apiSign();
        $list['count'] = WorkstarTask::app()->where(['uid' => $this->request->user->id])->count();
        $list['type0'] = WorkstarTask::app()->where(['uid' => $this->request->user->id])->where(['type' => 0])->count();
        $list['type1'] = WorkstarTask::app()->where(['uid' => $this->request->user->id])->where(['type' => 1])->count();
        $list['type2'] = WorkstarTask::app()->where(['uid' => $this->request->user->id])->where(['type' => 2])->count();
        $list['type3'] = WorkstarTask::app()->where(['uid' => $this->request->user->id])->where(['type' => 3])->count();
        $list['type4'] = WorkstarTask::app()->where(['uid' => $this->request->user->id])->where(['type' => 4])->count();
        $list['type5'] = WorkstarTask::app()->where(['uid' => $this->request->user->id])->where(['type' => 5])->count();
        return enjson(200,$list);
    }


    /**
     * 添加现场报修订单
     */
    public function sceneEdit(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        if(IS_POST){
            $data = [
                'name'                 => $this->request->param('name/s'), //姓名
                'address'              => $this->request->param('address/s'), //地址
                'phone'                => $this->request->param('phone/s'),//手机号
                'sale_id'              => $this->request->param('sale_id/d'),//客户产品ID
                'product_name'         => $this->request->param('product_name/s'),//产品名称
                'product_model'        => $this->request->param('product_model/s'),//产品型号
                'question'             => $this->request->param('question/s'),//故障描述
                'audio'                => $this->request->param('audio/s'),//录音
                'image'                => $this->request->param('image/s'),//图片
                'video'                => $this->request->param('video/s'),//图片
                'service_id'           => $this->request->param('service_id/s'),//服务类型
                'method_id'            => $this->request->param('method_id/d'), //服务方式
                'coordination'         => $this->request->param('coordination/d'), //协同人
                'coordination_remarks' => $this->request->param('coordination_remarks/s'), //协同人
                'real_question'        => $this->request->param('real_question/s'), //真实问题
                'programme'            => $this->request->param('programme/s'), //解决方案
                'fitting'              => $this->request->param('fitting/s', '', 'htmlspecialchars_decode'), //备件
                'discount_price'       => $this->request->param('discount_price/s'), //优惠
                'finish_image'       => $this->request->param('finish_image/s')//完成图片

            ];
            $this->validate($data,'Task.sceneEdit');
            app('api')->apiSign($data);
            $engineer = WorkstarEngineer::app()->where(['uid' => $this->request->user->id])->find();
            if(empty($engineer)){
                return enjson(403,'未找到工程师');
            }
            $data['engineer_id'] = $this->request->user->id; //工程师id
            $rel = WorkstarSale::app()->where(['id' => $data['sale_id']])->find();
            if(empty($rel)){
                return enjson(403,'未找到你的产品信息');
            }
            $data['code']       = $rel->code;
            $data['product_id'] = $rel->product_id;
            //判断是否客户
            $guest = WorkstarGuest::app()->where(['id' => $rel->guest_id])->find();
            $data['report_type']       = 2;
            $data['guest_id']          = $guest->id;
            $data['uid']               = $guest->uid?: 0;
            $data['order_no']          = order_no($guest->user?$guest->user->invite_code:'TEMP');
            $data['member_miniapp_id'] = $this->request->weapp->id;
            $data['type']              = 3;
            $result = WorkstarTask::create($data);
            $price = 0;
            $service_price = 0;
            if($data['fitting']){
                $list = json_decode($data['fitting']);
                foreach ($list as $l){
                    $fitting = WorkstarFittings::where(['member_miniapp_id' => $this->request->weapp->id,'id' => $l->id])->find();
                    if($fitting){
                        $price += $fitting->price * $l->num;
                        WorkstarFittingsBill::create(['member_miniapp_id' => $this->request->weapp->id,'task_id' =>  $result->id,'engineer_id' => $this->request->user->id,'fittings_id' => $fitting->id,'num' => $l->num,'price' => $fitting->price,'amount' => $fitting->price * $l->num,'order_cache' => $data['fitting'],'create_time' => time()]);
                    }
                }
            }
            $service_ids = explode(',',$data['service_id']);
            foreach ($service_ids as $id){
                $serviceInfo = WorkstarItems::app()->where(['id' => $id])->find();
                if($serviceInfo){
                    $service_price += $serviceInfo->price;
                }
            }
            $result->fitting_price        = $price;
            $result->service_price        = $service_price;
            $result->price                = $service_price + $price - ($result->discount_price ?? 0);
            if(empty($result->price)){
                $result->type = 4;
                $result->pay_type = 2;
            }
            $itemList = WorkstarItems::app()->where('id','in',$result->service_id)->select();
            $point = 0;
            foreach ($itemList as $item){
                    $point += $item->point;
            }
            $result->point = $point;
            $result->save();
            WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $result->id,'engineer_id' => $this->request->user->id,'remarks' =>  $engineer->occupation.'['.$engineer->title.']'.'创建现场工单']);
            return enjson($result?200:403,'现场工单创建成功',$result->order_no);
        }
    }


    /**
     * 添加到店报修订单
     */
    public function storeEdit(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须工程师以上权限');
        }
        if(IS_POST){
            $data = [
                'uid'            => $this->request->param('uid/d'), //用户id
                'name'           => $this->request->param('name/s'), //姓名
                'address'        => $this->request->param('address/s'), //地址
                'phone'          => $this->request->param('phone/s'),//手机号
                'sale_id'        => $this->request->param('sale_id/d'),//客户产品ID
                'product_id'     => $this->request->param('product_id/d'),//产品id
                'product_name'   => $this->request->param('product_name/s'),//产品名称
                'product_model'  => $this->request->param('product_model/s'),//产品型号
                'question'       => $this->request->param('question/s'),//故障描述
                'audio'          => $this->request->param('audio/s'),//录音
                'image'          => $this->request->param('image/s'),//图片
                'video'          => $this->request->param('video/s'),//图片
                'engineer_id'    => $this->request->param('engineer_id/d'), //工程师id
            ];
            $this->validate($data,'Task.storeEdit');
            app('api')->apiSign($data);
            $rel = WorkstarSale::app()->where(['id' => $data['sale_id']])->find();
            if(empty($rel)){
                return enjson(403,'未找到你的产品信息');
            }
            $data['code']       = $rel->code;
            $data['product_id'] = $rel->product_id;
            //判断是否客户
            $guest = WorkstarGuest::app()->where(['id' => $rel->guest_id])->find();
            $data['report_type']       = 3;
            $data['guest_id']          = $guest->id;
            $data['uid']               = $guest->uid?: 0;
            $data['order_no']          = order_no($guest->user?$guest->user->invite_code:'TEMP');
            $data['member_miniapp_id'] = $this->request->weapp->id;
            //判断是否工程师
            $engineer =  WorkstarEngineer::app()->where(['uid' => $data['engineer_id']])->find();
            if ($engineer){
               $data['type']              = -1;
               $data['accept_type']       = ($engineer->uid == $this->request->user->id) ? 0 : 1;
            }else{
                $data['engineer_id']      = 0;
            }
            $result = WorkstarTask::create($data);
            if($engineer){
                WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $result->id,'engineer_id' => $engineer->uid,'remarks' => '创建到店工单']);
            }else{
                WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' =>  $result->id,'engineer_id' => 0,'remarks' => '创建到店工单']);
            }
            return enjson($result?200:403,'工单创建成功',$result->order_no);
        }
    }

    /**
     * 绩效列表
     */
    public function achievements(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,2)){
            return enjson(403,'必须审单员以上权限');
        }
        $param['page']    = $this->request->param('page/d');
        $param['time']    = $this->request->param('time/s');
        $param['keyword'] = $this->request->param('keyword/s');
        app('api')->apiSign($param);
        $condition = [];
        if(!empty($param['time'])){
            list($y, $m) = explode('-', $param['time']);
            $begin = mktime(0, 0, 0, $m, 1, $y);
            $condition[] = ['create_time','>=', $begin];
            $condition[] = ['create_time','<=',mktime(23, 59, 59, $m, date('t', $begin), $y)];
        }
        $rel = WorkstarEngineer::app()->withSearch(['title'],['title' => $param['keyword']])->order('id desc')->page($this->page,10)->select();
        foreach ($rel as $index => $val){
            $rel[$index]['point']  = WorkstarTask::app()->where($condition)->where(['engineer_id' => $val->uid])->where('type','>',2)->sum('point');
            $rel[$index]['type_1'] = WorkstarTask::app()->where($condition)->where(['engineer_id' => $val->uid])->where('type', '<', 5)->count();
            $rel[$index]['type_2'] = WorkstarTask::app()->where($condition)->where(['engineer_id' => $val->uid])->where('type', '=', 2)->count();
            $rel[$index]['type_3'] = WorkstarTask::app()->where($condition)->where(['engineer_id' => $val->uid])->where('type', '=', 5)->count();
        }
        return enjson($rel->isEmpty()?204:200,$rel);
    }


    /**
     * 绩效详情
     */
    public function achievementsDetail(){
        if(!WorkstarEngineer::isAuth($this->request->user->id,0)){
            return enjson(403,'必须审单员以上权限');
        }
        $param['time']        = $this->request->param('time/s');
        $param['engineer_id'] = $this->request->param('engineer_id/d');
        app('api')->apiSign($param);
        $condition = [];
        if(!empty($param['time'])){
            list($y, $m) = explode('-', $param['time']);
            $begin = mktime(0, 0, 0, $m, 1, $y);
            $condition[] = ['create_time','>=', $begin];
            $condition[] = ['create_time','<=',mktime(23, 59, 59, $m, date('t', $begin), $y)];
        }
        $list['count'] = WorkstarTask::app()->where($condition)->count();
        $condition[] = ['engineer_id','=',  $param['engineer_id'] ?? $this->request->user->id];
        $list['myCount'] = WorkstarTask::app()->where($condition)->count();
        $condition[] = ['type','>',2];
        $list['point']  = WorkstarTask::app()->where($condition)->sum('point');
        $list['myCountSolve'] = WorkstarTask::app()->where($condition)->where(['is_solve' => 0])->count();
        $list['myCountNot'] = WorkstarTask::app()->where($condition)->where(['is_solve' => 1])->count();

        $methods = WorkstarMethod::app()->select();
        foreach ($methods as $index => $method){
            $methods[$index]['count'] =  WorkstarTask::app()->where($condition)->where(['method_id' => $method->id])->count();
            $methods[$index]['point'] =  WorkstarTask::app()->where($condition)->where(['method_id' => $method->id])->sum('point');
            $methods[$index]['achievements'] =  WorkstarTask::app()->where($condition)->where(['method_id' => $method->id])->sum('efficiency');
        }
        $list['methods'] = $methods;
        $list['accept_type_1'] = WorkstarTask::app()->where($condition)->where(['accept_type' => 0])->count();
        $list['accept_type_2'] = WorkstarTask::app()->where($condition)->where(['accept_type' => 1])->count();
        return enjson(200,$list);
    }
}