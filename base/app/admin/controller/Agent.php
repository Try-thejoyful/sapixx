<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * App management
 */
declare(strict_types=1);


namespace base\app\admin\controller;

use base\model\SystemTenant;
use base\model\SystemAgent;

class Agent extends Common
{
    /**
    * 代理列表
    * @access public
    * @return bool
    */
    public function index()
    {
        $view['list'] = SystemAgent::withCount('tenant')->order('id desc')->paginate($this->pages);
        $view['breadcrumb'] = [['name' =>'Dashboard','icon' =>'window'],['name' =>'Agent management','url' => (string)url('agent/index')]];
        return view()->assign($view);
    }

    /**
     * 添加和编辑
     */
    public function edit()
    {
        $id = $this->paramInt('id');
        if(IS_AJAX && IS_POST) {
            $data = [
                'id'                  => $id,
                'title'               => $this->request->param('title/s'),
                'price'               => $this->request->param('price/f'),
                'price_gift'          => $this->request->param('price_gift/d'),
                'recharge_price'      => $this->request->param('recharge_price/f'),
                'recharge_price_gift' => $this->request->param('recharge_price_gift/f'),
                'discount'            => $this->request->param('discount/d')
            ];
            $this->validate($data, 'Admin.agent');
            $data['id'] ? SystemAgent::update($data) : SystemAgent::create($data);
            return enjson(200, ['url' => (string)url('agent/index')]);
        } else {
            $view['info'] = SystemAgent::where(['id' => $id])->find();
            $view['breadcrumb'] = [['name' =>'Dashboard','icon' =>'window'],['name' =>'Agent management','url' => (string)url('agent/index')],['name' =>'Create / edit']];
            return view()->assign($view);
        }
    }

    /**
     * Locked授权
     * @param integer $id 用户ID
     */
    public function status()
    {
        $result = SystemAgent::where(['id' => $this->paramInt('id')])->find();
        if (empty($result)) {
            return enjson(404, 'Agent data does not exist or was deleted');
        }
        $result->is_enabled = $result->is_enabled ? 0 : 1;
        $result->save();
        return enjson(302);
    }

    /**
     * [删除]
     * @access public
     * @return bool
     */
    public function delete()
    {
        $id   = $this->paramInt('id');
        $info = SystemAgent::where(['id' => $id])->find();
        if (empty($info)) {
            return enjson(404, 'Agent data does not exist or was deleted');
        }
        $result = SystemTenant::where(['agent_id' => $id])->find();
        if($result) {
            return enjson(403, 'Agents exist under this level; deletion is blocked');
        }
        SystemAgent::destroy($id);
        return enjson(204);
    }
}
