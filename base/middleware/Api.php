<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * API中间件
 */
namespace base\middleware;

use think\App;
use think\facade\Request;
use base\model\SystemAppsClient;
use think\facade\Config;
use Hashids\Hashids;

class Api
{

    /** @var App */
    protected $app;

    public function __construct(App $app)
    {
        $this->app  = $app;
    }

    public function handle($request, \Closure $next)
    {
        $noSign = Config('route.controller_layer');
        $client = self::getApps($noSign);
        //除公共APIS接口外,其它API必须读取到应用
        if ($noSign != 'controller\service' && (empty($client) || !empty($client->apps->is_lock))){
            return enjson(11005,'API请求应用未找到'); 
        }
        //判断是否读取到应用
        if(!empty($client)){
            $request->client  = $client;
            $request->apps    = $client->apps;
            $request->app     = $client->app;
            $module = strtolower(trim($this->app->http->getName()));
            if($module != $request->app->appname && $module != 'apis'){
                return enjson(404,'请求API资源被拒绝'); 
            }
        }
        //API签名验证
        if ($noSign != 'api\service' && $noSign != 'controller\service') {
            $this->checkSign($client);
        }
        $request->config  = (object)$this->app->config->get('config');
        $request->configs = (object)$this->app->config->get('version');
        return $next($request);
    }

    /**
     * 接口验证
     * @return bool|array
     */
    public static function checkSign($client)
    {
        if(IS_DEBUG || !Config::get('api.sign_auth_on')){
            return true;
        }
        $sign      = Request::param('sign/s'); 
        $timestamp = Request::param('timestamp/s');
        $nonce_str = Request::param('nonce_str/s');
        if (empty($sign) || empty($timestamp) || empty($nonce_str)) {
            return exitjson(11003);
        }
        if (time()-$timestamp > Config::get('api.api_sige_time') || intval(time()-$timestamp) <= 0 ) {
            return exitjson(11005);
        }
        $param['api_id']    = $client->api_id;
        $param['timestamp'] = $timestamp;
        $param['nonce_str'] = $nonce_str;
        if (strcmp(app('jwt')->makeSign($param,$client->api_secret,'md5'),$sign) === 0) {
            return true;
        }
        return exitjson(11004);
    }

    /**
     * 读取应用信息
     * @return bool|object
     */
    protected function getApps($noSign)
    {
        //免签名流程
        if ($noSign == 'api\service' || $noSign == 'controller\service') {
            $get_id = Request::param('get/s');
            if(empty($get_id)){
                return false;
            }
            $hashids = new Hashids(config('api.jwt_salt'),6,config('api.safeid_meta'));
            $client_id = $hashids->decode($get_id);
            if(empty($client_id[0])){
                return false;
            }
            return SystemAppsClient::where(['id' => $client_id[0]])->cache(true)->find();
        }
        //开启调试
        if(IS_DEBUG){
            $api_id = Request::param('apiid/d');
        }
        //关闭调试
        if(!IS_DEBUG || empty($api_id)){
            $header = Request::header();
            if (empty($header['sapixx-apiid'])) {
                return false;
            }
            $api_id = $header['sapixx-apiid'];
        }
        if (empty($api_id) || !preg_match('/^[A-Za-z0-9][\w]*$/',$api_id)) {
            return false;
        }
        return SystemAppsClient::where(['api_id' => $api_id])->cache(true)->find();
    }

    public function end(\think\Response $response)
    {
        // 回调行为
    }
}
