<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 商户管理
 */
namespace app\goodpay\controller\admin;
use think\facade\Request;
use think\Validate;
use think\facade\Config;
use util\Util;
use Yurun\Util\HttpRequest;
use app\common\controller\Admin;
use app\goodpay\model\GoodpayStore;
use app\goodpay\event\WechatPay;

class Store extends Admin{

    public $mini_program   = []; 

    public function initialize(){
        parent::initialize();
        $this->assign('pathMaps',[['name'=>'商户管理','url'=>url("admin.store/index")]]);
    }

    /**
     * 商家关联
     * @return void
     */
    public function index(int $types = 0){
        if($types < 0 || $types > 2) $types = -1;
        $view['lists'] = GoodpayStore::where(['is_pass' => $types])->order('id desc')->paginate(20);
        $view['types'] = $types;
        return view()->assign($view);
    }

    /**
     * 商家关联
     * @return void
     */
    public function isPass(int $id = 2){
        $info = GoodpayStore::where(['id' => $id,'is_types' => 1])->where('is_pass','<>',0)->find();
        if(empty($info)){
            $this->error('未找到小微商家信息');
        }
        $data['applyment_id'] =  $info->applyment_id;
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
     * 提交给微信审核
     * @return void
     */
    public function pass(){
        if(request()->isAjax()){
            $data = [
                'business_code'      => trim(input('post.business_code/s','','htmlspecialchars')),
                'id_card_name'       => trim(input('post.id_card_name/s','','htmlspecialchars')),
                'id_card_number'     => trim(input('post.id_card_number/s','','htmlspecialchars')),
                'account_name'       => trim(input('post.id_card_name/s','','htmlspecialchars')),
                'account_bank'       => trim(input('post.account_bank/s','','htmlspecialchars')),
                'bank_address_code'  => trim(input('post.bank_address_code/s','','htmlspecialchars')),
                'account_number'     => trim(input('post.account_number/s','','htmlspecialchars')),
                'store_name'         => trim(input('post.store_name/s','','htmlspecialchars')),
                'store_address_code' => trim(input('post.bank_address_code/s','','htmlspecialchars')),
                'store_street'       => trim(input('post.store_street/s','','htmlspecialchars')),
                'merchant_shortname' => trim(input('post.merchant_shortname/s','','htmlspecialchars')),
                'service_phone'      => trim(input('post.contact_phone/s','','htmlspecialchars')),
                'product_desc'       => trim(input('post.product_desc/s','','htmlspecialchars')),
                'contact'            => trim(input('post.id_card_name/s','','htmlspecialchars')),
                'contact_phone'      => trim(input('post.contact_phone/s','','htmlspecialchars')),
            ];
            $validate = $this->validate($data,'Store.pass');
            if(true !== $validate){
                return json(['code'=>0,'msg'=>$validate]);
            }
            //读取信息
            $id = input('post.id/d');
            $store = GoodpayStore::where(['id' => $id,'is_types' => 1,'is_pass' => 0])->find();
            if(empty($store)){
                return json(['code'=>0,'msg'=>'审核信息不存在']); 
            }
            if(empty($store->store_entrance_pic_media_id)){
                return json(['code'=>0,'msg'=>'门店门口照片,未同步到微信']); 
            }
            if(empty($store->indoor_pic_media_id)){
                return json(['code'=>0,'msg'=>'店内环境照片,未同步到微信']); 
            }
            if(empty($store->id_card_copy_media_id)){
                return json(['code'=>0,'msg'=>'身份证人像面照片,未同步到微信']); 
            }
            if(empty($store->id_card_national_media_id)){
                return json(['code'=>0,'msg'=>'身份证国徽面照片,未同步到微信']); 
            }
            $data['store_entrance_pic'] = $store->store_entrance_pic_media_id;
            $data['indoor_pic']         = $store->indoor_pic_media_id;
            $data['id_card_copy']       = $store->id_card_copy_media_id;
            $data['id_card_national']   = $store->id_card_national_media_id;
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
            $card_time[0] = $id_time['start_time'];
            $card_time[1] = empty($id_time['end_time'])?'长期':$id_time['end_time'];
            $data['id_card_valid_time'] = json_encode($card_time);
            $rel = WechatPay::submit($store->member_miniapp_id,$data);
            if($rel['code'] == 0){
                return json($rel);
            }
            $store->is_pass   = 1;  //申请中
            $store->is_delete = 1; //禁止删除
            $store->applyment_id = $rel['data']['applyment_id'];
            $store->save();
            return json(['code'=>200,'msg'=>'成功提交开户申请,等待微信支付(5分钟后)审核结果','url' => url('admin.store/index')]); 
        }else{
            $id = Request::param('id');
            $info = GoodpayStore::where(['id' => $id,'is_types' => 1,'is_pass' => 0])->find();
            if(empty($info)){
                $this->error('未找到商家信息');
            }
            $info['start_time'] = $info->id_card_start_time ?:'';
            $info['end_time']   = $info->id_card_end_time ?:'';
            $view['info']       = $info;
            return view()->assign($view);
        }
    }

    //上传图片资源
    public function sync(int $id){
        $info = GoodpayStore::where(['id' => $id,'is_types' => 1,'is_pass' => 0])->find();
        if(empty($info)){
            $this->error('未找到需要同步资源的小微商家信息');
        }
        //图片路径读取
        $types = trim(input('post.types/d'));
        switch ($types) {
            case 1:
                $thumb_url = $info->indoor_pic;
                break;
            case 2:
                $thumb_url = $info->id_card_copy;
                break;
            case 3:
                $thumb_url = $info->id_card_national;
                break;
            default:
                $thumb_url = $info->store_entrance_pic;
                break;
        }
        $thumb_img = substr(parse_url($thumb_url)['path'],1);
        $config = config::get('upload.');   //读取配置
        $thumb_path = PATH_PUBLIC.$thumb_img;
        if($config['upload_driver'] == 'oss'){
            $thumb_path = PATH_PUBLIC.$thumb_img;
            if (!file_exists($thumb_path)) {
                if (Util::mkdir(dirname($thumb_path))) {
                    $http = new HttpRequest;
                    $http->download($thumb_path,$thumb_url);
                }
            }
        }else{
            $thumb_path = PATH_PUBLIC.$thumb_img;
        }
        $rel = WechatPay::uploadMedia($info->member_miniapp_id,$thumb_path);
        if($rel['code'] == 0){
            return json($rel);
        }
        switch ($types) {
            case 1:
                $info->indoor_pic_media_id = $rel['data']['media_id'];
                break;
            case 2:
                $info->id_card_copy_media_id = $rel['data']['media_id'];
                break;
            case 3:
                $info->id_card_national_media_id = $rel['data']['media_id'];
                break;
            default:
                $info->store_entrance_pic_media_id = $rel['data']['media_id'];
                break;
        }
        $info->save();
        return json(['code'=>200,'msg'=>'图片图片到微信服务器成功']);
    }

    /**
     * 商家关联
     * @return void
     */
    public function edit(){
        if(request()->isAjax()){
            $data = [
                'id'                => trim(input('post.id/d','','htmlspecialchars')),
                'mchid'             => trim(input('post.mchid/d','','htmlspecialchars')),
                'merchant_shortname'=> trim(input('post.merchant_shortname/s','','htmlspecialchars')),
                'store_name'        => trim(input('post.store_name/s','','htmlspecialchars')),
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
            $view['info'] = GoodpayStore::where(['id' => $id,'is_types' => 0])->find();
            if(empty($view['info'])){
                $this->error('未找到商家信息');
            }
            return view()->assign($view);
        }
    }

    //删除
    public function delStore(){
        $id = input('get.id/d');
        $result = GoodpayStore::where(['id' => $id,'is_delete' => 0])->delete();
        if($result){
            return json(['code'=>200,'msg'=>'操作成功']);
        }else{
            return json(['code'=>0,'msg'=>'删除失败,【小微商户禁止删除】禁止删除']);
        } 
    } 

    //绑定APPID配置API
    public function addsubdevconfig(int $id){
        $info = GoodpayStore::where(['id' => $id,'is_types' => 1,'is_pass' => 2])->find();
        if(empty($info)){
            $this->error('未找到需要同步资源的小微商家信息');
        }
        $data['sub_mch_id'] = $info ->mchid;
        $result = WechatPay::bindAppid($info->member_miniapp_id,$data);
        if($result == 0){
            return $result;
        }else{
            return json(['code'=>200,'msg'=>'绑定《云支付》成功']);
        } 
    }   
}