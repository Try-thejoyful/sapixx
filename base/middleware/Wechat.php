<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 微信控制器
 */

namespace base\middleware;

use think\App;
use think\facade\View;
use base\model\SystemAppsClient;
use Hashids\Hashids;

class Wechat
{

    /** @var App */
    protected $app;

    public function __construct(App $app)
    {
        $this->app  = $app;
    }

    public function handle($request, \Closure $next)
    {
        //读取站点信息
        $client = $request->client?:self::getApps();
        if(empty($client)){
            abort(404,'访问应用不存在或未开通服务');
        }
        //应用信息
        $request->client  = $client;
        $request->apps    = $client->apps;
        $request->app     = $client->app;
        //判断是否登录,没有登录直接退出
        if (empty($this->app->user->getLogin())) {
            $this->app->user->clearLogin();
            $wechat = app('wechat')->data([],'wechatapp')->new();
            code(apis('service/wechat/redirect',['get' =>$client->idcode],true));

            $url = $wechat->getOauth()->redirect(apis('service/wechat/redirect',['get' =>$client->idcode],true));
            code($url);
            // code(apis('service/wechat/redirect',['get' => $auth_type],true));

            $queries = [
                'component_appid' => $account->getAppId(),
                'pre_auth_code'   => $content['pre_auth_code'],
                'redirect_uri'    => $url,
                'auth_type'       => $auth_type,
            ];
            return 'https://mp.weixin.qq.com/cgi-bin/componentloginpage?'.http_build_query($queries);

            // $wechat->$oauth
            // $redirectUrl = $wechat->scopes(['snsapi_userinfo'])->redirect();
            // code($redirectUrl);
            $callback = app('wechat')->getAuthorizationUrl(apis('service/wechat/redirect',['type' => $auth_type],true),$auth_type);
            return redirect(urldecode($callback));
        }
        $request->user    = $this->app->user->getLogin();
        $request->config  = (object)$this->app->config->get('config');
        $request->configs = (object)$this->app->config->get('version');
        $request->web     = $request->config->site;
        View::assign(['web' => $request->web,'user' => $request->user,'apps' => $request->apps,'app' => $request->app,'configs' => (array)$request->configs]);
        return $next($request);
    }

    /**
     * 读取应用信息
     * @return bool|object
     */
    protected function getApps()
    {
        $get_id = $this->app->request->param('get/s');
        if(empty($get_id)){
            return false;
        }
        $hashids   = new Hashids(config('api.jwt_salt'),6,config('api.safeid_meta'));
        $client_id = $hashids->decode($get_id);
        if(empty($client_id[0])){
            return false;
        }
        return SystemAppsClient::where(['id' => intval($client_id[0])])->cache(true)->find();
    }

    public function end(\think\Response $response)
    {
        // 回调行为
    }
}
