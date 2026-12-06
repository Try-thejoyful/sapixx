<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * App store
 */
declare(strict_types=1);

namespace base\app\tenant\controller;
use base\model\SystemTenant;
use base\model\SystemTenantBill;
use base\model\SystemApps;
use base\model\SystemApp;
use time\Time;

class Store extends Common
{
    /**
     * App store
     */
    public function index()
    {
        $view['breadcrumb'] = [['name'=>'App store','icon' => 'bag-plus','url' => (string)url('store/index')],['name' => 'App list']];
        $view['list'] = SystemApp::where(['is_lock' => 0])->append(['config'])->order('sort asc,id desc')->paginate($this->setPage(9));
        return view()->assign($view);
    }

    /**
     * 购买App
     * @param integer $id
     */
    public function onbuy()
    {
        if (request()->isPost()) {
            $data = [
                'app_id'       => $this->request->param('app_id/d'),
                'title'        => $this->request->param('title/s'),
                'about'        => $this->request->param('about/s'),
                'safepassword' => $this->request->param('safepassword/s'),
                'agree'        => $this->request->param('agree/d', 0)
            ];
            $this->validate($data, 'Apps.onbuy');
            //判断Security password是否正确
            if (!password_verify(md5($data['safepassword']), $this->request->tenant->safe_password)) {
                return enjson(403, 'Incorrect security password');
            }
            //读取App
            $buyapp  = SystemApp::where(['id' => $data['app_id'],'is_lock' => 0])->find();
            if (empty($buyapp)) {
                return enjson(403, 'Application to activate was not found');
            }
            //判断帐号额度,如果价格<=0,就不在查询数据库
            if ($buyapp->price > 0) {
                $price = $buyapp->price;
                if (!empty($this->request->tenant->agent)) {
                    $price = money($buyapp->price*$this->request->tenant->agent->discount/10);
                }
                if (!SystemTenant::moneyDec($this->request->tenant->id, $price)) {
                    return enjson(403, 'Insufficient balance; please top up.');
                }
                //增加账单
                SystemTenantBill::create(['tenant_id' => $this->request->tenant->id,'state' => 1,'money' => -$price,'message' => 'Place order'.$buyapp->title.'App','order_sn' => uuid()]);
            }
            //新增购买列表
            $order['app_id']    = $buyapp->id;
            $order['logo']      = $buyapp->logo;
            $order['tenant_id'] = $this->request->tenant->id;
            $order['title']     = $data['title'];
            $order['about']     = $data['about'];
            $order['end_time']  = Time::daysAfter(365);
            $rel = SystemApps::create($order);
            return enjson(204,$rel);
        } else {
            $view['info'] = SystemApp::where(['id' => $this->request->param('id/d')])->find();
            if (!$view['info']) {
                $this->error('Application not found');
            }
            $view['breadcrumb'] = [['name'=>'App store','icon' => 'bag-plus','url' => (string)url('store/index')],['name' => 'Activate app']];
            return view()->assign($view);
        }
    }


    /**
     * 开通Trial app
     * @param integer $id
     */
    public function tryout()
    {
        if (request()->isPost()) {
            $data = [
                'app_id'       => $this->request->param('app_id/d'),
                'title'        => $this->request->param('title/s'),
                'about'        => $this->request->param('about/s'),
                'safepassword' => $this->request->param('safepassword/s'),
                'agree'        => $this->request->param('agree/d', 0)
            ];
            $this->validate($data, 'Apps.onbuy');
            //判断Security password是否正确
            if (!password_verify(md5($data['safepassword']), $this->request->tenant->safe_password)) {
                return enjson(403, 'Incorrect security password');
            }
            //读取App
            $buyapp  = SystemApp::where(['id' => $data['app_id'],'is_lock' => 0])->find();
            if (empty($buyapp)) {
                return enjson(403, 'Application to activate was not found');
            }
            if ($buyapp->expire_day <= 0) {
                return enjson(403, 'This app does not have trial permission enabled');
            }
            $rel = SystemApps::where(['app_id' => $buyapp->id,'tenant_id' => $this->request->tenant->id])->find();
            if ($rel) {
                return enjson(403, 'You have already tried this app once');
            }
            //新增购买列表
            $order['app_id']    = $buyapp->id;
            $order['logo']      = $buyapp->logo;
            $order['tenant_id'] = $this->request->tenant->id;
            $order['title']     = $data['title'];
            $order['about']     = $data['about'];
            $order['end_time']  = Time::daysAfter($buyapp->expire_day);
            $rel = SystemApps::create($order);
            return enjson(204,'Activated'.$buyapp->expire_day.'-day trial', $rel);
        } else {
            $view['info'] = SystemApp::where(['id' => $this->request->param('id/d')])->find();
            if (!$view['info']) {
                $this->error('Application not found');
            }
            $view['breadcrumb'] = [['name'=>'App store','icon' => 'bag-plus','url' => (string)url('store/index')],['name' => 'Trial app']];
            return view()->assign($view);
        }
    }
}
