<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 工单中心
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarFittingsBill;
use app\workstar\model\WorkstarProcess;
use app\workstar\model\WorkstarTask;
use app\workstar\model\WorkstarEngineer;
use time\Time;

class Task extends Common{

    //工单管理
    public function index(){
        $condition[] = ['is_lock','=',0];
        $type = $this->request->param('type');
        switch ($type) {
            case 1:
                $condition[] = ['type','=',0];
                break;
            case 2:
                $condition[] = ['type','=',1];
                break;
            case 3:
                $condition[] = ['type','=',2];
                break;
            case 4:
                $condition[] = ['pay_type','=',4];
                $condition[] = ['keep','=',1];
                break;
            case 5:
                $condition[] = ['pay_type','=',4];
                $condition[] = ['keep','=',2];
                break;
            case 6:
                $condition[] = ['pay_type','=',4];
                $condition[] = ['keep','=',3];
                break;
            default:
                $condition[] = ['type','<=',3];
                break;
        }
        $report = $this->request->param('report/d',0);
        switch ($report) {
            case 1:
                $condition[] = ['report_type','=',0];
                break;
            case 2:
                $condition[] = ['report_type','=',1];
                break;
            case 3:
                $condition[] = ['report_type','=',2];
                break;
            case 4:
                $condition[] = ['report_type','=',3];
                break;
        }
        //时间
        $time = $this->request->param('time/d',0);
        if($time){
            switch ($time) {
                case 1:
                    list($start, $end) = Time::today();
                    break;
                case 2:
                    list($start, $end) = Time::yesterday();
                    break;
                case 3:
                    list($start, $end) = Time::week();
                    break;
                case 4:
                    list($start, $end) = Time::lastWeek();
                    break;    
                case 5:
                    list($start, $end) = Time::month();
                    break; 
                default:
                    list($start, $end) = Time::lastMonth();
                    break;   
            }
            $condition[] = ['create_time', '>=', $start];
            $condition[] = ['create_time', '<=', $end];
        }else{
            $starttime = $this->request->param('starttime/s');
            if($starttime){
                $condition[] = ['create_time','>=',strtotime($starttime)];
            }
            $endtime  = $this->request->param('endtime/s');
            if($endtime){
                $condition[] = ['create_time','<=',strtotime($endtime)];
            }
        }
        //工程师
        $engineer = $this->request->param('engineer/s');
        if(!empty($engineer)){
            $rel = WorkstarEngineer::apps()->withSearch(['title'],['title' => $engineer])->find();
            if(!empty($rel)){
                $condition[] = ['engineer_id','=',$rel->id];
            }
        }
        //工单列表
        $view['lists'] = WorkstarTask::apps()->where($condition)
                        ->withSearch(['keyword'],['keyword' => $this->request->param('keyword/s')])
                        ->order('create_time desc')
                        ->paginate($this->pages);
        return view()->assign($view);
    }

    //归档工单
    public function over(){
        $condition  = [];
        $type = $this->request->param('type');
        switch ($type) {
            case 1:
                $condition[] = ['type','=',3];
                break;
            case 2:
                $condition[] = ['type','=',4];
                break;
            case 3:
                $condition[] = ['type','=',5];
                $condition[] = ['is_lock','=',1];
                break;
            default:
                $condition[] = ['type','>=',3];
                break;
        }
        $starttime = $this->request->param('starttime/s');
        if($starttime){
            $condition[] = ['create_time','>=',strtotime($starttime)];
        }
        $endtime  = $this->request->param('endtime/s');
        if($endtime){
            $condition[] = ['create_time','<=',strtotime($endtime)];
        }
        $keyword = $this->request->param('keyword');
        $view['lists'] = WorkstarTask::apps()->where($condition)->withSearch(['keyword'],['keyword' => $keyword])->order('create_time desc')->paginate($this->pages);
        return view()->assign($view);
    }

    //订单详情
    public function detail(int $id = 0){
        $info = WorkstarTask::apps()->where(['id' => $id])->find();
        if(empty($info)){
            $this->error('未找到工单信息');
        }
        $view['info'] = $info;
        return view()->assign($view);
    }

    //终止
    public function end(int $id){
        $result = WorkstarTask::apps()->where(['id' => $id])->find();
        $result->type     = 5;
        $result->is_lock  = 1;
        $result->update_time  = time();
        $result->save();
        return enjson(204);
    }
    
    //删除
    public function delete(int $id){
        $result = WorkstarTask::apps()->where(['id' => $id])->find();
        if($result->type){
            $result->is_lock = 1;
            $result->type    = 5;
            $result->save();
        }else{
            $result->delete();
            WorkstarProcess::where(['task_id' => $id])->delete();
            WorkstarFittingsBill::where(['task_id' => $id])->delete();
        }
        return enjson(204);
    }
}