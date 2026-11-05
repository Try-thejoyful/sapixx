<?php

/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 租户础控制器
 */

declare(strict_types=1);

namespace base;

use base\model\SystemUser;
use think\facade\View;

class TenantController extends BaseController
{
    //定义默认租户中间件
    protected $middleware = ['base\middleware\Tenant'];
    //强制访问控制
    protected $acl = [];
    //免于访问控制
    protected $aclOff = [];

    /**
     * 初始化
     */
    protected function initialize()
    {
        if (! empty($this->acl) || ! empty($this->aclOff)) {
            if (empty($this->acl)) {
                $this->middleware['base\middleware\Acl::class'] = ['except' => $this->aclOff];
            } else {
                $this->middleware['base\middleware\Acl::class'] = ['only' => $this->acl];
            }
        }
    }

    /**
     * 面包屑导航
     * 在控制器方法使用 $this->bread([['name'=>'名称',url=>'连接']]);
     */
    protected function bread(array $bread = [])
    {
        if ($this->app->tenant->getApps()) {
            array_unshift($bread, ['name' => $this->app->tenant->getApps('title'), 'icon' => 'house', 'url' => (string) url('tenant/index/welcome')]);
        }
        View::assign(['breadcrumb' => $bread]);
    }

    /**
     * 租户端搜索用户公共方法
     */
    public function selectUser()
    {
        if (IS_AJAX) {
            $keyword = $this->request->param('keyword/s');
            $page    = $this->request->param('page/d', 1);
            $list    = SystemUser::apps()->withSearch(['keyword'], ['keyword' => $keyword])->where(['is_delete' => 0, 'is_lock' => 0])->field(['id', 'apps_id', 'invite_code', 'face', 'nickname', 'phone'])->append(['as_face', 'as_nickname', 'as_phone'])->page($page, 10)->select();
            return enjson(200, $list->toArray());
        }
    }

    /**
     * 文件统一上传服务
     */
    public function upload()
    {
        if (IS_POST) {
            $private = $this->request->param('private/d', 0); //安全目录(本地private),对外不访问
            $local   = $this->request->param('local/d', 0);   //true强制本地
            $upload  = $this->app->upload;
            $result  = $local ? $upload->local() : $upload->start($private ? true : false);
            return enjson(200, $result);
        } else {
            $this->error('Not Found');
        }
    }
}
