<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 工单中心
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarFittingsBill;
use app\workstar\model\WorkstarProcess;
use app\workstar\model\WorkstarTask;
use app\workstar\model\WorkstarEngineer;
use app\workstar\model\WorkstarGuest;
use time\Time;

class Task extends Common{

    /**
     * 列表
     */
    public function index(){
        $condition   = [];
        $view['type']     = $this->request->param('type');
        $view['types']    = $this->request->param('types/d',0);
        $view['pay_type'] = $this->request->param('pay_type/d');
        $view['keep']     = $this->request->param('keep/d');
        $condition[] = ['is_lock','=',$view['types']];
        if($view['type'] !== NULL && intval($view['type']) < 8){
            $condition[] = ['type', '=',intval($view['type'])];
        }
        if(!empty($view['pay_type'])){
            $condition[] = ['pay_type', '=', $view['pay_type']];
        }
        if(!empty($view['keep'])){
            $condition[] = ['keep', '=', $view['keep']];
        }
        $starttime = $this->request->param('starttime/s');
        if($starttime){
            $condition[] = ['create_time','>=',strtotime($starttime)];
        }
        $endtime  = $this->request->param('endtime/s');
        if($endtime){
            $condition[] = ['create_time','<=',strtotime($endtime)];
        }
        //搜索先搜索工程师
        $keyword = $this->request->param('keyword');
        if($keyword){
            $engineer = WorkstarEngineer::apps()->withSearch(['title'],['title' => $keyword])->find();
            if($engineer){
                $condition[] = ['engineer_id','=',$engineer->uid];
                $keyword     = '';
            }else{
                $guest = WorkstarGuest::apps()->withSearch(['title'],['title' => $keyword])->find();
                if($guest){
                    $condition[] = ['guest_id','=',$guest->id];
                    $keyword     = '';
                }
            }
        }
        $view['lists']     = WorkstarTask::apps()->where($condition)->withSearch(['keyword'],['keyword' => $keyword])->order('create_time desc')->paginate($this->pages);
        $view['type_1']    = WorkstarTask::apps()->where(['type' => -1])->count();
        $view['type0']     = WorkstarTask::apps()->where(['type' => 0])->count();
        $view['type1']     = WorkstarTask::apps()->where(['type' => 1])->count();
        $view['type2']     = WorkstarTask::apps()->where(['type' => 2])->count();
        $view['type3']     = WorkstarTask::apps()->where(['type' => 3])->count();
        $view['type4']     = WorkstarTask::apps()->where(['type' => 4])->count();
        $view['type5']     = WorkstarTask::apps()->where(['type' => 5])->count();
        $view['pay_type']  = WorkstarTask::apps()->where(['pay_type' => 3])->count();
        $view['keep1']     = WorkstarTask::apps()->where(['keep' => 1])->count();
        $view['keep2']     = WorkstarTask::apps()->where(['keep' => 2])->count();
        return view()->assign($view);
    }



    /**
     * @param int $id
     * @return \think\response\View
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * 订单详情
     */
    public function detail(int $id = 0){
        $info           = WorkstarTask::apps()->where(['id' => $id])->find();
        $view['imgs']   = empty($info->image) ? [] : explode(',',$info->image);
        $view['videos'] = empty($info->video) ? [] : explode(',',$info->video);
        $view['sign_images']   = empty($info->sign_image) ? [] : explode(',',$info->sign_image);
        $view['finish_images']   = empty($info->finish_image) ? [] : explode(',',$info->finish_image);
        $view['info']   = $info;
        return view()->assign($view);
    }

    /**
     * @return \think\response\Json
     * @throws \think\Exception
     * @throws \think\exception\PDOException
     * 删除订单
     */
    public function delete(int $id){
        
        $result  = WorkstarTask::apps()->where(['id' => $id])->delete();
        if($result){
            WorkstarFittingsBill::apps()->where(['task_id' => $id])->delete();
            return enjson(200,'操作成功');
        }else{
            return enjson(0,'操作失败');
        }
    }

    //修改订单状态
    public function state(){
        $id   = $this->request->param('id');
        $keep = $this->request->param('keep');
        if($keep){
            $result = WorkstarTask::apps()->where(['id' => $id])->update(['keep' => $keep]);
        }else{
            $result = WorkstarTask::apps()->where(['id' => $id])->update(['keep' => $keep,'pay_type' => 3,'type' => 4]);
        }
        $info = WorkstarTask::apps()->where(['id' => $id])->find();
        if($info){
            $process = WorkstarProcess::apps()->where(['order_id' => $id,'remarks' => '管理员已处理'])->find();
            if(empty($process)){
                WorkstarProcess::create(['member_miniapp_id' => $this->request->weapp->id,'order_id' => $id,'engineer_id' => $info->engineer_id,'remarks' => '管理员已处理','create_time' => time()]);
            }
        }
        return enjson($result ? 200 : 0);
    }


    /**
     * @return \think\response\Json
     * 新的报修工单
     */
    public function message(){
        $count = WorkstarTask::apps()->where(['is_new' => 0])->count();
        WorkstarTask::apps()->where(['is_new' => 0])->update(['is_new' => 1]);
        return enjson(200,'成功',$count);
    }


    /**
     * 锁定授权
     * @param integer $id 用户ID
     */
    public function islock(int $id){
        $info = WorkstarTask::where(['id' => $id])->find();
        if($info){
            $info->is_lock = $info->is_lock ? 0 : 2;
            $result = $info->save();
            if($result){
                return enjson(200);
            }
        }
        return enjson(0,'解锁失败');
    }
}