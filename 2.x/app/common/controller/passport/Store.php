<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 应用商店
 */
namespace app\common\controller\passport;
use app\common\model\SystemMember;
use app\common\model\SystemMemberMiniapp;
use app\common\model\SystemMiniapp;

class Store extends Common{
    
    /**
     * 应用商店
     */
    public function index(){
        $view['breadcrumb'] = [['name'=>'应用商品','url' => (string)url('passport/store')],['name' => '应用列表']];
        $view['list'] = SystemMiniapp::order('sort asc,id desc')->paginate($this->setPage(12));
        return view()->assign($view);
    }


    /**
     * 应用详情
     */
    public function details(int $id){
        $view['info'] = SystemMiniapp::where(['id' => $id])->find();
        if(!$view['info']){
            $this->error('未找到应用');
        }
        $view['breadcrumb'] = [['name'=>'应用商品','url' => (string)url('passport/store')],['name' => $view['info']->title]];
        return view()->assign($view);
    }

    /**
     * 购买应用
     * @param integer $id
     * @return void
     */
    public function gobuy(int $id){
        if (request()->isPost()) {
            $data = [
            'member_id'    => $this->user->id,
            'id'           => $this->request->param('miniapp_id/d'),
            'title'        => $this->request->param('appname/s'),
            'safepassword' => $this->request->param('safepassword/s'),
        ];
            $validate = $this->validate($data, 'MemberBank.buy');
            if (true !== $validate) {
                return json(['code'=>0,'msg'=>$validate]);
            }
            //判断安全密码是否正确
            $isPass = empty($this->user->safe_password) ? SystemMember::checkPasspord($this->user->id, $data['safepassword']) : SystemMember::checkSafePasspord($this->user->id, $data['safepassword']);
            if (!$isPass) {
                return enjson(0, '密码不正确');
            }
            $miniapp  = SystemMiniapp::where(['id' => $data['id'],'is_lock' => 0])->field('id,sell_price,template_id')->find();
            if (empty($miniapp)) {
                return json(['code'=>0,'msg'=>'未找到应用']);
            }
            //如果价格<=0，就不在查询数据库
            if ($miniapp->sell_price > 0) {
                $rel = SystemMemberBank::moneyJudge($this->user->id, $miniapp->sell_price);
                if ($rel) {
                    return json(['code'=>0,'msg'=>'余额不足,请充值']);
                }
            }
            //新增购买列表
            $order['member_id']  = (int)$data['member_id'];
            $order['miniapp_id'] = (int)$data['id'];
            $order['update_var'] = (int)$miniapp->template_id;
            $order['start_time'] = time();
            $order['end_time']   = time() + 31536000;
            //创建订单、账单、扣费
            $id = SystemMemberMiniappOrder::insertGetId($order);
            SystemMemberBank::moneyUpdate($this->user->id, -$miniapp->sell_price);
            SystemMemberBankBill::create(['state' => 1,'money' => $miniapp->sell_price,'member_id' => $this->user->id,'message' => '购买应用程序' . $data['title'],'update_time' => time()]);
            //同步创建客户应用并生成服务ID
            $member_miniapp_id = SystemMemberMiniapp::insertGetId(['miniapp_order_id' => $id,'member_id' => $this->user->id,'miniapp_id' => $data['id'],'appname' => $data['title'],'create_time' => time()]);
            SystemMemberMiniapp::where(['id' => $member_miniapp_id])->update(['service_id' => uuid(3, true, $member_miniapp_id)]); //生成应用服务ID
            //设置当前管理的应用ID
            Passport::setMiniapp(['member_id' => $this->user->id,'miniapp_id' => $miniapp->id,'member_miniapp_id' => $member_miniapp_id]);  //设置登录
            return json(['code'=>200,'msg'=>'开通成功,授权你的公众号或小程序即可开始使用','parent' => 1]);
        } else {
            $view['info'] = SystemMiniapp::where(['id' => $id])->find();
            if(!$view['info']){
                $this->error('未找到应用');
            }
            $view['index'] = $this->request->param('index/d',0);
            return view()->assign($view);
        }
    }
}