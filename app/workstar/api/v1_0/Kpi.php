<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @api 绩效查询
 */
namespace app\workstar\api\v1_0;
use base\ApiController;
use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarTask;

class Kpi extends ApiController{

    //访问控制
    protected $middlewares = ['app\workstar\middleware\Engineer'];
    
    //绩效列表
    public function achievements(){
        $time    = $this->request->param('time/s');
        $keyword = $this->request->param('keyword/s');
        $this->validate(['date' => $time],'Task.date');
        list($y, $m) = explode('-',$time);
        $begin = mktime(0, 0, 0,$m,1,$y);
        $condition[] = ['create_time','>=', $begin];
        $condition[] = ['create_time','<=',mktime(23,59,59,$m,date('t',$begin),$y)];
        $task_sum = WorkstarTask::apps()->where($condition)->fieldRaw('sum(rate) as rates,sum(minute) as minutes')->select()->toArray();
        $task = ['rate' => $task_sum[0]['rates']?:0,'minute' => $task_sum[0]['minutes']?:0];
        $rel = WorkstarEngineer::apps()
                ->withSum(['task' => function(object $query, mixed &$alias) use( $condition){
                    $query->where($condition);
                    $alias = 'task_rate';
                }],'rate')
                ->withSum(['task' => function(object $query, mixed &$alias) use( $condition){
                    $query->where($condition);
                    $alias = 'task_minute';
                }],'minute')
                ->withSearch(['title'],['title' => $keyword])
                ->order('id desc')
                ->page($this->page,10)
                ->select();
        $data = [];
        foreach ($rel as $index => $val){
            $data[$index]['id']     = $val->id;
            $data[$index]['title']  = $val->title;
            $data[$index]['minute'] = $task['minute']?round($val->task_minute/$task['minute']*100,2):'0.00';
            $data[$index]['rate']   = $task['rate']?round($val->task_rate/$task['rate']*100,2):'0.00';
            $data[$index]['type_1'] = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $val->id])->where('type','=', 1)->count();
            $data[$index]['type_2'] = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $val->id])->where('type','=', 2)->count();
            $data[$index]['type_3'] = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $val->id])->where('type','>=',3)->count();
        }
        return enjson($rel->isEmpty()?204:200,$data);
    }

    //绩效详情
    public function achievementsDetail(){
        $time = $this->request->param('time/s');
        $id   = $this->request->param('id/d');
        $this->validate(['ids' => $id,'date' => $time],'Task.idDate');
        list($y, $m) = explode('-',$time);
        $begin = mktime(0, 0, 0,$m,1,$y);
        $condition[] = ['create_time','>=', $begin];
        $condition[] = ['create_time','<=',mktime(23,59,59,$m,date('t',$begin),$y)];
        //绩效
        $task_sum = WorkstarTask::apps()->where($condition)->fieldRaw('sum(rate) as rates,sum(minute) as minutes')->select()->toArray();
        $task = ['rate' => $task_sum[0]['rates']?:0,'minute' => $task_sum[0]['minutes']?:'0.00'];
        $rel = WorkstarTask::apps()->where($condition)->field('sum(rate) as rates,sum(minute) as minutes')->where(['engineer_id' => $id])->find();
        $data['minute']   = $rel->minutes?($task['minute']?round($rel->minutes/$task['minute']*100):'0.00'):'0.00';
        $data['rate']     = $rel->rates?($task['rate']?round($rel->rates/$task['rate']*100):'0.00'):'0.00';
        //单数
        $data['count']    = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $id])->count();
        $data['type_1']   = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $id])->where('type','=', 1)->count();
        $data['type_2']   = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $id])->where('type','=', 2)->count();
        $data['type_3']   = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $id])->where('type','>=',3)->count();
        $data['accept_1'] = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $id])->where('accept_type','=',1)->count();
        $data['accept_2'] = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $id])->where('accept_type','=',2)->count();
        //金额
        $price = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $id])->where('type','>=',2)->fieldRaw('sum(price) as price,sum(items_price) as items_price,sum(fitting_price) as fitting_price,sum(discount_price) as discount_price')->select();
        $data['price'] = [
            'price'           => $price[0]->price??0,
            'items_price'    => $price[0]->items_price??0,
            'fitting_price'  => $price[0]->fitting_price??0,
            'discount_price' => $price[0]->discount_price??0,
            'non_price'      => WorkstarTask::apps()->where($condition)->where(['engineer_id' => $id])->where('type','=',2)->sum('price')
        ];
        //欠款
        $keep_price = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $id])->fieldRaw('sum(price) as price,keep')->group('keep')->select()->toArray();
        $keep = array_combine(array_column($keep_price,'keep'),$keep_price);
        $data['keep'] = ['keep0' => $keep['0']['price']??'0.00','keep1' => $keep['1']['price']??'0.00','keep2' => $keep['2']['price']??'0.00','keep3' => $keep['3']['price']??'0.00','keep4' => $keep['4']['price']??'0.00',];
        return enjson(200,$data);
    }
}