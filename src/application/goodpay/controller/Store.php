<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 商户管理
 */
namespace app\goodpay\controller;
use think\facade\Request;
use think\Validate;
use app\common\controller\Manage;
use app\goodpay\model\GoodpayStore;
use app\goodpay\event\WechatPay;

class Store extends Manage{


    public $mini_program   = []; 

    public function initialize(){
        parent::initialize();
        $this->mini_program = ['member_miniapp_id' => $this->member_miniapp_id];
        $this->assign('pathMaps',[['name'=>'商户管理','url'=>url("store/index")]]);
    }

    /**
     * 商家关联
     * @return void
     */
    public function index(int $types = 0){
        $where = [];
        if($this->user['parent_id']){
            $where['member_id'] = $this->user['id']; 
        }
        $is_types = $this->request->param('is_types/d',0); 
        if($is_types > 0){
            $where['is_types'] = $is_types == 1 ?? 0; 
        }
        switch ($types) {
            case 1: //待审
                $where['is_pass'] = 0; 
                break;
            case 2: //审核
                $where['is_pass'] = 1; 
                break;
            case 3: //已开通
                $where['is_pass'] = 2; 
                break;
            case 4:
                $where['is_pass'] = -1; 
                break;
        }
        $view['lists'] = GoodpayStore::where($this->mini_program)->where($where)->order('id desc')->paginate(20);
        $view['types'] = $types;
        $view['is_types'] = $is_types;
        return view()->assign($view);
    }
    
    /**
     * 申请开通小微商户
     * @return void
     */
    public function reg(){
        if(request()->isAjax()){
            $data = [
                'member_miniapp_id'  => $this->member_miniapp_id,
                'merchant_shortname' => trim(input('post.merchant_shortname/s','','htmlspecialchars')),
                'store_name'         => trim(input('post.store_name/s','','htmlspecialchars')),
                'store_street'       => trim(input('post.store_street/s','','htmlspecialchars')),
                'contact_phone'      => trim(input('post.contact_phone/s','','htmlspecialchars')),
                'product_desc'       => trim(input('post.product_desc/s','','htmlspecialchars')),
                'store_entrance_pic' => trim(input('post.store_entrance_pic/s','','htmlspecialchars')),
                'indoor_pic'         => trim(input('post.indoor_pic/s','','htmlspecialchars')),
                'id_card_name'       => trim(input('post.id_card_name/s','','htmlspecialchars')),
                'id_card_number'     => trim(input('post.id_card_number/s','','htmlspecialchars')),
                'id_card_copy'       => trim(input('post.id_card_copy/s','','htmlspecialchars')),
                'id_card_national'   => trim(input('post.id_card_national/s','','htmlspecialchars')),
                'account_bank'       => trim(input('post.account_bank/s','','htmlspecialchars')),
                'account_number'     => trim(input('post.account_number/s','','htmlspecialchars')),
                'bank_address_code'  => trim(input('post.bank_address_code/s','','htmlspecialchars')),
                'business_code'      => strtoupper(md5('MIC'.order_no())),
                'member_id'          => $this->user['id'],
            ];
            $validate = $this->validate($data,'Store.reg');
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $id_time['start_time'] = trim(input('post.start_time/s','','htmlspecialchars'));
            $id_time['end_time']   = trim(input('post.end_time/s','','htmlspecialchars'));
            $validate_time = Validate::make()->rule('start_time', 'require|date')->rule('end_time','date')->check($id_time);
            if(true !== $validate_time){
                return json(['code'=>0,'msg'=>'身份证有效期填写错误']);
            }
            if(!empty($id_time['end_time'])){
                if(strtotime($id_time['start_time']) > strtotime($id_time['end_time'])){
                    return json(['code'=>0,'msg'=>'身份证有效期开始日期不能大于结束日期']);
                }
            }
            $data['id_card_start_time'] = $id_time['start_time'];
            $data['id_card_end_time']   = $id_time['end_time'] ?:'';
            $result =  GoodpayStore::reg($data);
            if($result){
                return json(['code'=>200,'url'=>url('store/index'),'msg'=>'操作成功']);
            }else{
                return json(['code'=>0,'msg'=>'操作失败']);
            }
        }else{
            return view();
        }
    }

    /**
     * 未通过审核待提交
     * @return void
     */
    public function rebuild(){
        if(request()->isAjax()){
            $data = [
                'id'                 => trim(input('post.id/d','','htmlspecialchars')),
                'member_miniapp_id'  => $this->member_miniapp_id,
                'merchant_shortname' => trim(input('post.merchant_shortname/s','','htmlspecialchars')),
                'store_name'         => trim(input('post.store_name/s','','htmlspecialchars')),
                'store_street'       => trim(input('post.store_street/s','','htmlspecialchars')),
                'contact_phone'      => trim(input('post.contact_phone/s','','htmlspecialchars')),
                'product_desc'       => trim(input('post.product_desc/s','','htmlspecialchars')),
                'store_entrance_pic' => trim(input('post.store_entrance_pic/s','','htmlspecialchars')),
                'indoor_pic'         => trim(input('post.indoor_pic/s','','htmlspecialchars')),
                'id_card_name'       => trim(input('post.id_card_name/s','','htmlspecialchars')),
                'id_card_number'     => trim(input('post.id_card_number/s','','htmlspecialchars')),
                'id_card_copy'       => trim(input('post.id_card_copy/s','','htmlspecialchars')),
                'id_card_national'   => trim(input('post.id_card_national/s','','htmlspecialchars')),
                'account_bank'       => trim(input('post.account_bank/s','','htmlspecialchars')),
                'account_number'     => trim(input('post.account_number/s','','htmlspecialchars')),
                'bank_address_code'  => trim(input('post.bank_address_code/s','','htmlspecialchars')),
                'business_code'      => strtoupper(md5('MIC'.order_no())),
                'member_id'          => $this->user['id'],
            ];
            $validate = $this->validate($data,'Store.reg');
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $id_time['start_time'] = trim(input('post.start_time/s','','htmlspecialchars'));
            $id_time['end_time']   = trim(input('post.end_time/s','','htmlspecialchars'));
            $validate_time = Validate::make()->rule('start_time', 'require|date')->rule('end_time','date')->check($id_time);
            if(true !== $validate_time){
                return json(['code'=>0,'msg'=>'身份证有效期填写错误']);
            }
            if(!empty($id_time['end_time'])){
                if(strtotime($id_time['start_time']) > strtotime($id_time['end_time'])){
                    return json(['code'=>0,'msg'=>'身份证有效期开始日期不能大于结束日期']);
                }
            }
            $data['id_card_start_time'] = $id_time['start_time'];
            $data['id_card_end_time']   = $id_time['end_time'] ?:'';
            $result =  GoodpayStore::reg($data);
            if($result){
                return json(['code'=>200,'url'=>url('store/index'),'msg'=>'操作成功']);
            }else{
                return json(['code'=>0,'msg'=>'操作失败']);
            }
        }else{
            $id = Request::param('id');
            $info = GoodpayStore::where(['id' => $id,'is_types' => 1])->where('is_pass','<=','0')->find();
            if(empty($info)){
                $this->error('未找到商家信息');
            }
            $info['start_time'] = $info->id_card_start_time ?:'';
            $info['end_time']   = $info->id_card_end_time ?:'';
            $view['info']       = $info;
            return view()->assign($view);
        }
    }
    
    /**
     * 商家关联
     * @return void
     */
    public function isPass(int $id = 2){
        $where = [];
        if($this->user['parent_id']){
            $where['member_id'] = $this->user['id']; 
        }
        $info = GoodpayStore::where(['member_miniapp_id'=>$this->member_miniapp_id,'id' => $id,'is_types' => 1])->where($where)->where('is_pass','<>',0)->find();
        if(empty($info)){
            $this->error('未找到小微商家信息');
        }
        $data['applyment_id']  = $info->applyment_id;
        $data['business_code'] = $info->business_code;
        $rel = WechatPay::getState($info->member_miniapp_id,$data);
        if($rel['code'] == 0){
            $this->error($rel['msg']);
        }
        if ($info->is_pass == 1) { //审核中
            if($rel['data']['applyment_state'] == 'REJECTED'){
                $info->is_pass = -1;
                $info->save();
            }
            if($rel['data']['applyment_state'] == 'TO_BE_SIGNED' || $rel['data']['applyment_state'] == 'FINISH'){
                $info->mchid   = $rel['data']['sub_mch_id'];
                $info->is_pass = 2;
                $info->save();
            }
        }
        if ($info->is_pass == 2) {  //被冻结
            if($rel['data']['applyment_state'] == 'FROZEN'){
                $info->status = 1;
                $info->save();
            }
        }
        $view['info']  = $info;
        $view['state'] = $rel['data'];
        return view()->assign($view);
    }

    /**
     * 商家关联
     * @return void
     */
    public function add(){
        if(request()->isAjax()){
            $data = [
                'member_miniapp_id' => $this->member_miniapp_id,
                'mchid'             => trim(input('post.mchid/d','','htmlspecialchars')),
                'merchant_shortname'=> trim(input('post.merchant_shortname/s','','htmlspecialchars')),
                'store_name'        => trim(input('post.store_name/s','','htmlspecialchars')),
                'contact_phone'     => trim(input('post.contact_phone/s','','htmlspecialchars')),
                'store_street'      => trim(input('post.store_street/s','','htmlspecialchars')),
                'member_id'         => $this->user['id'],
                'business_code'     => strtoupper(md5('MIC'.order_no())),
            ];
            $validate = $this->validate($data,'Store.edit');
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $mchid = GoodpayStore::where(['mchid' => $data['mchid']])->count();
            if($mchid){
                return json(['code'=>0,'msg'=>'商户号重复']);
            }
            $result =  GoodpayStore::edit($data);
            if($result){
                return json(['code'=>200,'url'=>url('store/index'),'msg'=>'操作成功']);
            }else{
                return json(['code'=>0,'msg'=>'操作失败']);
            }
        }else{
            return view();
        }
    }

    /**
     * 商家关联
     * @return void
     */
    public function edit(){
        if(request()->isAjax()){
            $data = [
                'member_miniapp_id' => $this->member_miniapp_id,
                'id'                => trim(input('post.id/d','','htmlspecialchars')),
                'mchid'             => trim(input('post.mchid/d','','htmlspecialchars')),
                'store_name'        => trim(input('post.store_name/s','','htmlspecialchars')),
                'merchant_shortname'=> trim(input('post.merchant_shortname/s','','htmlspecialchars')),
                'contact_phone'     => trim(input('post.contact_phone/s','','htmlspecialchars')),
                'store_street'      => trim(input('post.store_street/s','','htmlspecialchars')),
            ];
            $validate = $this->validate($data,'Store.edit');
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            $mchid = GoodpayStore::where(['mchid' => $data['mchid']])->where('id','<>',$data['id'])->count();
            if($mchid){
                return json(['code'=>0,'msg'=>'商户号重复']);
            }
            $result =  GoodpayStore::edit($data);
            if($result){
                return json(['code'=>200,'url'=>url('store/index'),'msg'=>'操作成功']);
            }else{
                return json(['code'=>0,'msg'=>'操作失败']);
            }
        }else{
            $id = Request::param('id');
            $view['info'] = GoodpayStore::where($this->mini_program)->where(['id' => $id,'is_types' => 0])->find();
            if(empty($view['info'])){
                $this->error('未找到商家信息');
            }
            return view()->assign($view);
        }
    }

    //删除
    public function delStore(){
        $id = input('get.id/d');
        $result = GoodpayStore::where($this->mini_program)->where(['id' => $id,'is_delete' => 0])->delete();
        if($result){
            return json(['code'=>200,'msg'=>'操作成功']);
        }else{
            return json(['code'=>403,'msg'=>'删除失败']);
        } 
    }

    /**
     * 判断商户是否重复
     * @return boolean
     */
    public function is_mchid(){
        $mchid = trim(input('post.param/d','','htmlspecialchars'));
        if(empty($mchid)){
            return json(['status'=>'n','info'=>'未输入值']);
        }
        $result = GoodpayStore::where(['mchid' => $mchid])->find();
        if(empty($result)){
            return json(['status'=>'y','info'=>'商户号可用']);
        }else{
            return json(['status'=>'n','info'=>'商户号重复']);
        }
    }
    
    /**
     * 置顶/取消
     * @param integer $id 用户ID
     */
    public function isTop(int $id){
        if($this->user['parent_id']){
            return json(['code'=>0,'msg'=>'你没有权限设置默认支付渠道']);
        }
        $result = GoodpayStore::isTop( $this->member_miniapp_id,$id);
        if(!$result){
            return json(['code'=>0,'msg'=>'操作失败']);
        }else{
            return json(['code'=>200,'msg'=>'操作成功']);
        }
    } 

   /**
     * 查看城市编码
     * @param integer $id 用户ID
     */
    public function bankAddressCode(){
        $parms = [
            'province' => trim(input('get.province/s','','htmlspecialchars')),
            'city'     => trim(input('get.city/s','','htmlspecialchars')),
            'district' => trim(input('get.district/s','','htmlspecialchars'))
        ];
        $validate = $this->validate($parms,'Store.address_code');
        if (true !== $validate) {
            return json(['code'=>403,'msg'=>$validate]);
        }
        $jsonStr = file_get_contents(PATH_STATIC.'goodpay/citycode.json');
        $arr = json_decode($jsonStr, true);
        if(empty($arr['中国'][$parms['province']])){
            return json(['code'=>403,'msg'=>'省份和地区不存在']);
        }
        if(empty($arr['中国'][$parms['province']][$parms['city']])){
            $code = $arr['中国'][$parms['province']][$parms['district']]['code'];
        }else{
            $code = $arr['中国'][$parms['province']][$parms['city']][$parms['district']]['code'];
        }
        return json(['code'=>200,'msg'=>'成功','data'=> $code]);
    }

    /**
     * 选择商户号
     * @return void
     */
    public function selectmch(){
        $keyword = trim(input('get.keyword','','htmlspecialchars'));
        if(empty($keyword)){
            $sql = GoodpayStore::where($this->mini_program);
        }else{
            $sql = GoodpayStore::whereLike('merchant_shortname','%'.$keyword.'%'); 
        }
        $where = [];
        if($this->user['parent_id']){
            $where['member_id'] = $this->user['id']; 
        }
        $where['is_pass'] = 2;
        $view['lists']    = $sql->where($where)->order('id desc')->paginate(20);
        $view['input']    = trim(input('get.input','','htmlspecialchars'));
        $view['keyword']  = $keyword;
        return view()->assign($view);
    }

    /**
     * 选择商家列表
     */
    public function selectStore(){
        $condition = [];
        $keyword = Request::param('keyword/s');
        if(!empty($keyword)){
            $condition[] = ['store_name','like','%'.$keyword.'%'];
        }
        $view['lists']  = GoodpayStore::where($this->mini_program)->where($condition)->order('id desc')->paginate(20);
        $view['keyword']= $keyword;
        $view['input']  = Request::param('input');
        return view()->assign($view);
    }
}