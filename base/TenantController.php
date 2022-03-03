<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 租户础控制器
 */

namespace base;

use base\model\SystemUser;
use think\facade\View;

class TenantController extends BaseController
{

    protected $middleware = ['tenant'];

   /**
     * 面包屑导航
     * 在控制器方法使用 $this->bread([['name'=>'名称',url=>'连接']]);
     */
    protected function bread(array $bread = []){ 
        if($this->app->tenant->getApps()){
            array_unshift($bread,['name'=> $this->app->tenant->getApps('title'),'icon' =>'house','url'=>(string)url('tenant/apps/index')]);
        }
        View::assign(['breadcrumb' => $bread]);
    }

   /**
     * 租户端搜索用户公共方法
     */
    public function slectUser(){ 
        if(IS_AJAX){
            $keyword = $this->request->param('keyword/s');
            if(empty($keyword)){
                return enjson(204);
            }
            $list = SystemUser::apps()->withSearch(['keyword'],['keyword' => $keyword])->where(['is_delete' => 0,'is_lock'=> 0])->hidden(['safe_password','password'])->limit(5)->select();
            $list->filter(function($value){
                $value->text = $value->nickname.($value->phone?'[Tel:'.$value->phone.']':'');
                return $value;
            });
            return enjson(200,$list->toArray());
        }
    }
}
