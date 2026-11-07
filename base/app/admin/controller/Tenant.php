<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 用户管理
 */
declare(strict_types=1);


namespace base\app\admin\controller;

use base\model\SystemTenant;
use base\model\SystemApps;
use base\model\SystemTenantBill;
use base\model\SystemTenantApps;
use base\model\SystemAgent;
use util\Ary;

class Tenant extends Common
{
    /**
     * 会员列表
     */
    public function index($types = 0, $keyword = null)
    {
        $condition[] = ['parent_id','=',0];
        switch ($types) {
            case 1:
                $condition[] = ['is_lock','=',1];
                break;
            case 2:
                $condition[] = ['agent_id','>',0];
                break;
            default:
                $condition[] = ['is_lock','=',0];
                break;
        }
        if(!empty($keyword)) {
            $condition[] = ['phone_id','=',$keyword];
        }
        $view['list'] = SystemTenant::withCount(['apps','subTenant'])->where($condition)->order('id desc')->paginate($this->pages);
        $view['breadcrumb'] = [['name' =>'控制面板','icon' =>'window'],['name' =>'租户管理','url' => (string)url('tenant/index')]];
        return view()->assign($view);
    }

    /**
     * 编辑用户
     */
    public function edit()
    {
        if(IS_AJAX && IS_POST) {
            $data = [
                'id'            => $this->request->param('id/d', 0),
                'agent_id'      => $this->request->param('agent_id/d', 0),
                'username'      => $this->request->param('username/s'),
                'phone_id'      => $this->request->param('phone/d'),
                'password'      => $this->request->param('password/s'),
                'safe_password' => $this->request->param('safe_password/s')
            ];
            $this->validate($data, 'Tenant.edit');
            //判断手机号是否重复
            if($data['id']) {
                $condition[] = ['id','<>',$data['id']];
            }
            $condition[] = ['phone_id','=',$data['phone_id']];
            $info = SystemTenant::where($condition)->find();
            if(!empty($info)) {
                return enjson(0, '手机账号已存在');
            }
            SystemTenant::edit($data);
            return enjson(200, ['url' =>(string)url('tenant/index')]);
        } else {
            $view['info']  = SystemTenant::where(['id'=>$this->request->param('id/d', 0)])->find();
            $view['agent'] = SystemAgent::order('id desc')->field('id,title')->select();
            return view()->assign($view);
        }
    }

    /**
     * 删除
     * @access public
     * @return bool
     */
    public function delete()
    {
        $id   = $this->paramInt('id');
        $info = SystemTenant::where(['id' => $id])->find();
        if (empty($info)) {
            return enjson(404, '租户不存在或已删除');
        }
        $apps = SystemApps::where(['tenant_id' => $id])->find();
        $bill = SystemTenantBill::where(['tenant_id' => $id])->find();
        if(!empty($apps) || !empty($bill)) {
            return enjson(403, '租户已产生数据,禁止删除.');
        }
        SystemTenantApps::where(['tenant_id' => $id])->delete();
        SystemTenant::destroy($id);
        return enjson(204);
    }

    /**
     * 用户账单
     */
    public function details()
    {
        $id    = $this->paramInt('id');
        $types = $this->paramInt('types');
        $money = $this->paramInt('money');
        $view['tenant'] = SystemTenant::withCount(['apps','subTenant'])->where(['id' => $id])->find();
        if (empty($view['tenant'])) {
            $this->error('租户数据已失效,请返回列表刷新后重试');
        }
        $view['apps']   = SystemApps::where(['tenant_id'=>$id,'is_lock'=>$types])->order('id desc')->select();
        $condition[] = ['tenant_id','=',$id];
        if($money) {
            $condition[] = ['money',$money == 1 ? '>' : '<',0];
        }
        $view['bill'] = SystemTenantBill::where($condition)->order('id desc')->paginate($this->pages);
        $view['breadcrumb'] = [['name' =>'控制面板','icon' =>'window'],['name' =>'租户管理','url' => (string)url('tenant/index')],['name' =>'租户详情']];
        return view()->assign($view);
    }

    /**
     * 开通的应用
     */
    public function apps()
    {
        $id    = $this->paramInt('id');
        $types = $this->paramInt('types', 2);
        $condition[] = ['tenant_id','=',$id];
        if($types != 2) {
            $condition[] = ['is_lock','=',$types ? 1 : 0];
        }
        $view['apps'] = SystemApps::where($condition)->order('id desc')->select();
        return view()->assign($view);
    }

    /**
     * 包含子帐号
     */
    public function children()
    {
        $id    = $this->paramInt('id');
        $types = $this->paramInt('types', 2);
        $condition[] = ['parent_id','=',$id];
        if($types != 2) {
            $condition[] = ['is_lock','=',$types ? 1 : 0];
        }
        $view['list'] = SystemTenant::withCount(['apps','subTenant'])->where($condition)->order('id desc')->select();
        return view()->assign($view);
    }

    /**
     * 帐号充值
     */
    public function recharge()
    {
        if(IS_AJAX && IS_POST) {
            $data = [
                'id'         => $this->request->param('id/d', 0),
                'money'      => $this->request->param('money/d', 0),
                'lock_money' => $this->request->param('lock_money/d', 0),
                'free_app'   => $this->request->param('free_app/d', 0)
            ];
            $this->validate($data, 'Tenant.recharge');
            $info = SystemTenant::where(['id' => $data['id']])->find();
            if(empty($info)) {
                return enjson(0);
            }
            // 余额递增需使用ORM表达式,直接赋数组会被字段类型转换强制转字符串
            $info->inc('money', $data['money'])->inc('lock_money', $data['lock_money'])->save();
            if($data['money'] > 0) {
                SystemTenantBill::create(['state' => 1,'money' => $data['money'],'tenant_id'=>$info->id,'message' =>'平台充值到账户余额']);
            }
            if($data['lock_money'] > 0) {
                SystemTenantBill::create(['state' => 1,'money' => $data['lock_money'],'tenant_id'=>$info->id,'message' =>'平台赠送到赠送账户']);
            }
            return enjson(200);
        } else {
            $view['info']  = SystemTenant::where(['id'=>$this->request->param('id/d', 0)])->find();
            return view()->assign($view);
        }
    }

    /**
     * 检测手机号是否重复
     */
    public function isphone()
    {
        $tenant_id = $this->request->param('id/d');
        $phone     = $this->request->param('phone');
        if($tenant_id) {
            $result = SystemTenant::where('id', '<>', $tenant_id)->where(['phone_id' => $phone])->find();
        } else {
            $result = SystemTenant::where(['phone_id' => $phone])->find();
        }
        if($result) {
            return json(['error'=>'手机号重复']);
        } else {
            return json(['ok'=>'手机号可用']);
        }
    }

    /**
     * 锁定
     * @param integer $id 用户ID
     */
    public function islock()
    {
        //统一状态切换返回码:302 由前端公共请求库处理为刷新当前页
        if (! SystemTenant::lock($this->paramInt('id'))) {
            return enjson(404, '租户不存在或已删除');
        }
        return enjson(302);
    }

    /**
     * 锁定配置
     * @param integer $id 用户ID
     */
    public function lockConfig()
    {
        if (! SystemTenant::lockConfig($this->paramInt('id'))) {
            return enjson(404, '租户不存在或已删除');
        }
        return enjson(302);
    }

    /**
     * 批量删除账单
     * @param integer $id 用户ID
     */
    public function multiAction()
    {
        if (! IS_POST) {
            return enjson(403, '请求方式错误');
        }
        $ids = $this->request->param('ids/s');
        $ids = array_values(array_filter(Ary::array_int($ids, true), fn ($id) => $id > 0));
        if (empty($ids)) {
            return enjson(403, '没有选择要删除的账单');
        }
        SystemTenantBill::where(['id' =>$ids])->delete();
        return enjson(204);
    }

    /**
     * 批量清空失败账单
     * @param integer $id 用户ID
     */
    public function multiDelete()
    {
        if (! IS_POST) {
            return enjson(403, '请求方式错误');
        }
        SystemTenantBill::where(['state' => 0])->delete();
        return enjson(204);
    }
}
