<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/read/license.html
 * @link https://www.sapixx.com
 * @api 工单管理
 */

namespace app\workstar\api\v1_0;

use base\ApiController;
use app\workstar\model\WorkstarTask;
use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarGuest;
use app\workstar\model\WorkstarProcess;
use app\workstar\model\WorkstarProduct;
use app\workstar\model\WorkstarSale;
use app\workstar\model\WorkstarSetting;

class User extends ApiController
{
    //访问控制
    protected $aclOff = ['config','detail'];
    //客户ID
    protected $middlewares = ['app\workstar\middleware\Guest' => ['except' => ['config']]];
    //访问类型
    protected $method = ['userCreate' => 'post','engineerCreate' => 'post'];
    //列表字段
    protected $field  = 'id,is_lock,is_solve,type,pay_type,keep,report_type,level,code,order_no,product_model,product_name,name,address,phone,price,accept_time,sign_time,create_time';
    //字段追加
    protected $append = ['statetext','reporttext','paytext'];

    //读取配置
    public function config()
    {
        $data = ['is_login' => false,'is_guest' => false,'is_engineer' => false,'is_any' => false];
        $data['user']     = ['face' => DOMAIN.'common/img/nickname.png','phone' => '未绑手机','nickname' => '微信用户'];
        $data['engineer'] = [];
        $data['guest']    = [];
        if($this->request->user) {
            $data['is_login'] = true;
            $data['user'] = [
                'is_bindphone' => $this->request->user->phone ? true : false,
                'face'         => $this->request->user->face??DOMAIN.'common/img/nickname.png',
                'phone'        => $this->request->user->phone??'未绑手机',
                'nickname'     => $this->request->user->nickname??'',
            ];
            $setting = WorkstarSetting::setting();
            $data['is_any'] = !empty($setting['is_any']);
            //工程师
            $enginee = WorkstarEngineer::apps()->uid()->where(['is_delete' => 0])->field('id,uid,level')->find();
            if($enginee) {
                $data['is_engineer'] = true;
                $data['engineer']    = $enginee;
            }
            //客户
            $guest = WorkstarGuest::apps()->uid()->find();
            if($guest) {
                $data['is_guest'] = true;
                $data['guest']    = $guest;
            }
        }
        return enjson(200, $data);
    }

    //我的客户信息
    public function guest()
    {
        $rel = WorkstarGuest::apps()->uid()->with(['user'])->append(['typestext'])->find();
        return enjson($rel ? 200 : 204, $rel);
    }

    //我的工单
    public function index()
    {
        $param = $this->request->only(['keyword' => '','type' => 6,'page' => 1]);
        $setting = WorkstarSetting::setting();
        if(empty($setting) || empty($setting['show_type'])) {
            if(!$this->request->guest_id) {
                return enjson(204);
            }
            $condition[] = ['guest_id','=',$this->request->guest_id];
        } else {
            $condition[] = ['uid','=',$this->request->user->id];
        }
        switch ($param['type']) {
            case 1: //待接单
                $condition[] = ['type','=',0];
                break;
            case 2: //已接单
                $condition[] = ['type','=',1];
                break;
            case 3: //待结算
                $condition[] = ['type','=',2];
                break;
            case 4: //待评价
                $condition[] = ['type','=',3];
                break;
            case 5: //已完成
                $condition[] = ['type','=',4];
                break;
            case 6: //所有未完成
                $condition[] = ['type','<=',3];
                break;
        }
        $rel = WorkstarTask::apps()->withSearch(['keyword'], ['keyword' => $param['keyword']])->where($condition)
            ->field($this->field)
            ->append(['statetext'])
            ->page($this->page, 10)
            ->order('id desc')
            ->select();
        return enjson($rel->isEmpty() ? 204 : 200, $rel);
    }

    //单详情
    public function detail()
    {
        $id = $this->request->param('id/d', 0);
        $this->validate(['ids' => $id], 'Task.ids');
        $rel = WorkstarTask::apps()->with(['process','sale','method'])
            ->append(['items','statetext','paytext','reporttext'])
            ->where(['id' => $id])
            ->find();
        if(empty($rel)) {
            return enjson(403);
        }
        return enjson(200, $rel);
    }

    //工单统计
    public function counts()
    {
        $condition['guest_id'] = $this->request->guest_id;
        $list['all']    = WorkstarTask::apps()->where($condition)->count();
        $list['type_1'] = WorkstarTask::apps()->where($condition)->where('type', '<', 2)->count();  //待接、接单
        $list['type_2'] = WorkstarTask::apps()->where($condition)->where('type', '=', 2)->count();  //待结算
        $list['type_3'] = WorkstarTask::apps()->where($condition)->where('type', '>=', 3)->count();  //已完成
        return enjson(200, $list);
    }

    //快速与扫码创建工单
    public function userCreate()
    {
        $param = [
            'report_type'   => $this->request->param('report_type/d', 0),
            'name'          => $this->request->param('name/s'),
            'address'       => $this->request->param('address/s'),
            'phone'         => $this->request->param('phone/s'),
            'product_id'    => $this->request->param('product_id/d', 0),
            'sale_id'       => $this->request->param('sale_id/d', 0),
            'product_name'  => $this->request->param('product_name/s'),
            'product_model' => $this->request->param('product_model/s'),
            'question'      => $this->request->param('question/s'),
            'images'        => $this->request->param('images/a', []),
            'longitude'     => $this->request->param('longitude/s'),
            'latitude'      => $this->request->param('latitude/s'),
            'level'         => $this->request->param('level/s', '常规'),
        ];
        if(empty($param['product_id']) && empty($param['sale_id'])) {
            return enjson(403, '未选择要提供服务的产品');
        }
        $this->validate($param, 'Task.userCreate');
        //判断是否有并行工单
        $setting = WorkstarSetting::setting();
        if(empty($setting) || empty($setting['is_multiple'])) {
            $map1 = [['apps_id', '=', $this->request->apps->id],['uid','=', $this->request->user->id],['type', '<=', 2]];
            $map2 = [['apps_id', '=', $this->request->apps->id],['uid','=', $this->request->user->id],['pay_type', '=',4],['keep','=',2]];
            $map3 = [['apps_id', '=', $this->request->apps->id],['uid','=', $this->request->user->id],['pay_type', '=',4],['keep','=',3]];
            $info = WorkstarTask::whereOr([ $map1, $map2, $map3 ])->find();
            if($info) {
                return enjson(307, '还有工单未完成或欠款', ['cancel'=>'取消','confirm'=>'查看','url' => '/packageUser/task/detail?id='.$info->id]);
            }
        }
        //读取产品
        if($param['sale_id']) {
            $sale = WorkstarSale::apps()->where(['id' => $param['sale_id']])->find();
            if(empty($sale)) {
                return enjson(403, '未找到产品信息');
            }
            //判断已销产品是否重复提交
            $task = WorkstarTask::where([['sale_id','=',$sale->id],['type','<=',2]])->find();
            if($task) {
                return enjson(307, '同一产品工单还未完成', ['cancel'=>'取消','confirm'=>'查看','url' => '/packageUser/task/detail?id='.$task->id]);
            }
            $param['product_id'] = $sale->product_id;
            $param['code']       = $sale->code;
            $param['sale_id']    = $sale->id;
            $param['guest_id']   = $sale->guest_id;
        } else {
            $product = WorkstarProduct::apps()->where(['id' => $param['product_id']])->find();
            if(empty($product)) {
                return enjson(403, '未找到产品信息');
            }
            //判断产品是否重复提交
            $task = WorkstarTask::where([['uid','=',$this->request->user->id],['product_id','=',$product->id],['type','<=',2]])->find();
            if($task) {
                return enjson(307, '同一产品工单还未完成', ['cancel'=>'取消','confirm'=>'查看','url' => '/packageUser/task/detail?id='.$task->id]);
            }
            $param['product_id'] = $product->id;
            $param['code']       = 'LS'.uuid();
            //判断当前用户是否客户,如果是客户并判断是否有绑定的所属产品
            $guest = WorkstarGuest::apps()->uid()->find();
            if($guest) {
                $param['guest_id']   = $guest->id;
                $sale = WorkstarSale::apps()->where(['product_id' => $product->id,'guest_id' => $guest->id])->find();
                if($sale) {
                    $param['sale_id'] = $sale->id;
                    $param['code']    = $sale->code;
                }
            }
        }
        $param['finish_image'] = [];
        $param['order_no']     = strtoupper($this->request->user->invite_code.uuid());
        $param['apps_id']      = $this->request->apps->id;
        $param['uid']          = $this->request->user->id;
        $result = WorkstarTask::create($param);
        if($result) {
            WorkstarProcess::create(['apps_id' => $this->request->apps->id,'task_id' =>  $result->id,'engineer_id' => 0,'remarks' => '创建工单']);
            return enjson(301, '成功(Success)', ['url' => '/packageUser/task/detail?id='.$result->id]);
        }
        return enjson(403, '工单创建失败');
    }

    //到店工单
    public function engineerCreate()
    {
        $param = [
            'report_type'   => $this->request->param('report_type/d', 2),
            'engineer_id'   => $this->request->param('engineer_id/d', 0),
            'name'          => $this->request->param('name/s'),
            'address'       => $this->request->param('address/s'),
            'phone'         => $this->request->param('phone/s'),
            'guest_id'      => $this->request->param('guest_id/d', 0),
            'sale_id'       => $this->request->param('sale_id/d', 0),
            'product_name'  => $this->request->param('product_name/s'),
            'product_model' => $this->request->param('product_model/s'),
            'question'      => $this->request->param('question/s'),
            'images'        => $this->request->param('images/a', []),
            'level'         => $this->request->param('level/s', '常规'),
            'longitude'     => $this->request->param('longitude/s'),
            'latitude'      => $this->request->param('latitude/s'),
        ];
        $this->validate($param, 'Task.engineerCreate');
        if(empty($param['sale_id'])) {
            return enjson(403, '必须选择工单产品');
        }
        if($param['report_type'] >= 3 && !$param['engineer_id']) {
            return enjson(403, '为指派服务工程师');
        }
        if($param['engineer_id']) {
            $engineer = WorkstarEngineer::field('id')->find($param['engineer_id']);
        } else {
            $engineer = WorkstarEngineer::apps()->uid()->field('id')->find();
        }
        if(empty($engineer)) {
            return enjson(403, '未找到工程师');
        }
        $guest = WorkstarGuest::apps()->where(['id' => $param['guest_id']])->find();
        if(empty($guest)) {
            return enjson(403, '未找到客户信息');
        }
        $sale = WorkstarSale::apps()->where(['guest_id' => $guest->id,'id' => $param['sale_id']])->find();
        if(empty($sale)) {
            return enjson(403, '未找到产品信息');
        }
        //判断已销产品是否重复提交
        $task = WorkstarTask::where([['sale_id','=',$sale->id],['type','<=',2]])->find();
        if($task) {
            return enjson(307, '同一产品工单还未完成', ['cancel'=>'取消','confirm'=>'查看','url' => '/packageUser/task/detail?id='.$task->id]);
        }
        //判断是否有并行工单
        $setting = WorkstarSetting::setting();
        if(empty($setting) || empty($setting['is_multiple'])) {
            $map1 = [['apps_id', '=', $this->request->apps->id],['guest_id','=', $guest->id],['type', '<=', 2]];
            $map2 = [['apps_id', '=', $this->request->apps->id],['guest_id','=', $guest->id],['pay_type', '=',4],['keep','=',2]];
            $map3 = [['apps_id', '=', $this->request->apps->id],['guest_id','=', $guest->id],['pay_type', '=',4],['keep','=',3]];
            $info = WorkstarTask::whereOr([ $map1, $map2, $map3 ])->find();
            if ($info) {
                return enjson(307, '有工单未完成或欠款', ['cancel'=>'取消','confirm'=>'去查看','url' => '/packageUser/task/detail?id='.$info->id]);
            }
        }
        //开始入库
        $param['guest_id']     = $guest->id;
        $param['uid']          = $guest->uid??$this->request->user->id;
        $param['product_id']   = $sale->product_id;
        $param['sale_id']      = $sale->id;
        $param['code']         = $sale->code;
        $param['order_no']     = strtoupper($this->request->user->invite_code.uuid());
        $param['apps_id']      = $this->request->apps->id;
        $param['type']         = 1;
        $param['engineer_id']  = $engineer->id??0;
        $param['accept_type']  = $param['report_type']==2 ? 2 : 1;
        $param['accept_time']  = time();
        $param['finish_image'] = [];
        if($param['report_type'] == 2) {
            $param['is_sign']        = 1;
            $param['sign_time']      = time();
            $param['sign_longitude'] = $param['longitude'];
            $param['sign_latitude']  = $param['latitude'];
        }
        $result = WorkstarTask::create($param);
        if(!$result) {
            return enjson(403, '工单创建失败');
        }
        if($param['report_type'] == 2) {
            WorkstarProcess::create(['apps_id' => $this->request->apps->id,'task_id' => $result->id,'engineer_id' => $engineer->id,'remarks' => '创建现场工单']);
        } else {
            $create_engineer = WorkstarEngineer::uid()->field('id')->find();
            WorkstarProcess::create(['apps_id' => $this->request->apps->id,'task_id' => $result->id,'engineer_id' => $create_engineer->id??0,'remarks' => '创建到店工单']);
            WorkstarProcess::create(['apps_id' => $this->request->apps->id,'task_id' => $result->id,'engineer_id' => $engineer->id,'remarks' => '指派工程师']);
        }
        return enjson(301, '成功(Success)', ['url' => '/packageService/task/detail?id='.$result->id]);
    }

    //工单支付
    public function payment()
    {
        $param = [
            'id'    => $this->request->param('id/d'),
            'rate'  => $this->request->param('rate/d', 3)
        ];
        $this->validate($param, 'Task.setRate');
        $result = WorkstarTask::find($param['id']);
        if(empty($result) || $result->is_lock >= 1) {
            return enjson(204, '工单未找到或禁止服务');
        }
        //支付结算
        if($result->pay_type == 0 || $result->pay_type == 4) {
            if($result->keep == 1  || $result->keep == 4) {
                return enjson(204, '免单/零元工单不用付款');
            }
            $rel = app('wepay')->name($result->product_name.'产品工单服务')
                ->orderid($result->order_no)
                ->fee($result->price)
                ->notify(api('service', 'notify/task/index', ['get' => $this->request->client->id_code]))
                ->postJson('v3/pay/transactions/jsapi');
            return enjson(200, app('wepay')->buildWeapp($rel['prepay_id']));
        }
        return enjson(204, '当前工单禁止支付操作');
    }

    //对工单进行评价
    public function rate()
    {
        $param = [
            'id'    => $this->request->param('id/d'),
            'rate'  => $this->request->param('rate/d', 3)
        ];
        $this->validate($param, 'Task.setRate');
        $result = WorkstarTask::find($param['id']);
        if(empty($result) || $result->is_lock >= 1) {
            return enjson(403, '工单未找到或禁止服务');
        }
        if($result->type == 3) {
            $result->type    = 4;
        }
        $result->rate        = $param['rate'];
        $result->update_time = time();
        $result->save();
        WorkstarProcess::create(['apps_id' => $this->request->apps->id,'task_id' => $result->id,'engineer_id' => 0,'remarks' => '服务评级('.$param['rate'].')星']);
        return enjson(200);
    }
}
