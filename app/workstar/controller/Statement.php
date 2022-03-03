<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 业绩报表 
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarAsk;
use app\workstar\model\workstarAskCate;
use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarTask;

class Statement extends Common
{
    /**
     * 工单统计
     */
    public function order(){
        $condition   = [];
        $starttime = $this->request->param('starttime/s');
        if($starttime){
            $condition[] = ['create_time','>=',strtotime($starttime)];
        }
        $endtime  = $this->request->param('endtime/s');
        if($endtime){
            $condition[] = ['create_time','<=',strtotime($endtime)];
        }
        $view['lists']  = WorkstarTask::apps()->where($condition)->withSearch(['keyword'],['keyword' => $this->request->param('keyword')])->order('create_time desc')->paginate($this->pages);
        $view['type']  = WorkstarTask::apps()->count();
        $view['type5']  = WorkstarTask::apps()->where(['type' => 5])->count();
        $view['count']  = WorkstarTask::apps()->sum('price');
        $view['count5']  = WorkstarTask::apps()->where(['type' => 5])->count('price');
        return view()->assign($view);
    }

    /**
     * 工单统计
     */
    public function engineer(){
        $condition   = [];
        $starttime = $this->request->param('starttime/s');
        if($starttime){
            $condition[] = ['create_time','>=',strtotime($starttime)];
        }
        $endtime  = $this->request->param('endtime/s');
        if($endtime){
            $condition[] = ['create_time','<=',strtotime($endtime)];
        }
        $lists = WorkstarEngineer::apps()->paginate($this->pages);
        foreach ($lists as $key => $info){
            $lists[$key]['count'] = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $info['uid']])->where('type','=',5)->count();
            $lists[$key]['uncount'] = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $info['uid']])->where('type','<',4)->count();
            $lists[$key]['price'] = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $info['uid']])->where('type','=',5)->sum('price');
            $lists[$key]['unprice'] = WorkstarTask::apps()->where($condition)->where(['engineer_id' => $info['uid']])->where('type','<',4)->sum('price');
            $lists[$key]['rate'] = WorkstarTask::apps()->field('*,(sum(rate)/(count(id) * 5))  as rates')->where($condition)->where(['engineer_id' => $info['uid']])->where('type','<',4)->find();
        }
        $view['count'] = WorkstarTask::apps()->where($condition)->where('type','=',5)->count();
        $view['uncount'] = WorkstarTask::apps()->where($condition)->where('type','<',4)->count();
        $view['price'] = WorkstarTask::apps()->where($condition)->where('type','=',5)->sum('price');
        $view['unprice'] = WorkstarTask::apps()->where($condition)->where('type','<',4)->sum('price');
        $view['rate'] = WorkstarTask::apps()->field('*,(sum(rate)/(count(id) * 5))  as rates')->where($condition)->where('type','<',4)->find();
        $view['lists']  = $lists;
        return view()->assign($view);
    }
}