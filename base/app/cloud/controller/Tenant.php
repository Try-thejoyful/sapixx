<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * 租户端
 */
declare(strict_types=1);


namespace base\app\cloud\controller;

use base\TenantController;
use base\app\cloud\model\Cloud;

class Tenant extends TenantController
{
    protected $method = ['actApp' => 'post'];

    /**
     * Home
     */
    public function index()
    {
        $this->bread([['name' => 'App dashboard']]);
        $view['cloud'] = Cloud::apps()->find();
        return view()->assign($view);
    }

    /**
     * 初始化
     */
    public function actApp()
    {
        try {
            $rel = event('CloudSync')[0];
            return enjson($rel['code'], $rel['message'], $rel['data']);
        } catch (\Exception $e) {
            return enjson(403, 'Cloud app configuration is invalid');
        }
    }
}
