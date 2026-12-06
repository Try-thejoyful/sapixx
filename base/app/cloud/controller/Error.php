<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * Web端
 */
declare(strict_types=1);


namespace base\app\cloud\controller;

use base\BaseController;
use base\model\SystemTenant;
use base\model\SystemConfig;
use base\model\SystemApp;
use base\model\SystemApps;
use base\app\cloud\model\CloudApps;
use think\facade\Validate;
use code\Code;
use filter\Filter;

class Error extends BaseController
{
    public function __call($method, $param): void
    {
        try {
            $controller = strtolower(trim($this->request->controller()));
            $appname    = Filter::filter_str($method == 'index' ? $controller : $method);
            $token      = $param['token']??'';
            $validate = Validate::rule(['appname' => 'require|alphaDash','token' =>'require|alphaDash']);
            if (!$validate->check(['appname' => $appname,'token' => $token])) {
                abort(11003, $validate->getError());
            }
            $configs  = SystemConfig::configs('license');
            if(empty($configs['key'])) {
                abort(403, 'Platform app id and auth secret are not enabled');
            }
            //解析并验证token
            $token_param = Code::de(str_replace(['-','_',''], ['+','/','='], $token), $configs['key']);
            if(!$token_param) {
                abort(11004, 'Token expired or verification failed');
            }
            parse_str($token_param, $param);
            $tokenValidate = Validate::rule(['cloud_id' => 'require|alphaNum','cloud_host' => 'require','cloud_login_id' => 'require|mobile','cloud_expiry' => 'require|number']);
            if (!$tokenValidate->check($param)) {
                abort(11003, $tokenValidate->getError());
            }
            //找到App
            $buyapp = SystemApp::where(['appname' => $appname])->find();
            if (empty($buyapp)) {
                abort(11005, 'Application to initialize was not found');
            }
            $phone_id = $param['terminal_uid']??$param['cloud_login_id'];
            //盒子App是否开通
            $cloud = CloudApps::where(['cloud_id' => $param['cloud_id']])->find();
            //判断是否创建账号
            $condition = empty($cloud) ? ['phone_id' => $phone_id] : ['id' => $cloud->uid];
            $tenant = SystemTenant::where($condition)->find();
            if(empty($tenant)) {
                $tenant = SystemTenant::create([
                    'username'      => 'user_'.getcode(6),
                    'phone_id'      => $phone_id,
                    'login_time'    => time(),
                    'login_ip'      => request()->ip(),
                    'parent_id'     => 0,
                    'password'      => password_hash(md5($param['cloud_id']), PASSWORD_DEFAULT),
                    'safe_password' => password_hash(md5(substr($phone_id, -6)), PASSWORD_DEFAULT)]);
            }
            if($tenant->is_lock) {
                abort(11005, 'Account locked by the app service platform');
            }
            //判断创建App
            if(empty($cloud)) {
                $apps  = SystemApps::create(['app_id' => $buyapp->id,'logo' => $buyapp->logo,'title' => $buyapp->title,'about' => $buyapp->about,'end_time' => $param['cloud_expiry'],'tenant_id' => $tenant->id]);
                $cloud = CloudApps::create(['cloud_id' => $param['cloud_id'],'apps_id' => $apps->id,'uid' => $tenant->id]);
            } else {
                $apps = SystemApps::where(['tenant_id' => $tenant->id,'id' => $cloud->apps_id])->find();
                if(empty($apps)) {
                    abort(11005, 'App has been unlisted on the service platform');
                }
                //最后同步时间
                CloudApps::where(['apps_id' => $apps->id])->update(['update_time' => time()]);
                //判断是否续费
                if($apps->getData('end_time') <= $param['cloud_expiry']) {
                    $apps->end_time = $param['cloud_expiry'];
                    $apps->is_lock  = 0;
                    $apps->save();
                }
                if($apps->is_lock) {
                    abort(11005, 'Application expired; please renew first');
                }
            }
            if(IS_POST) {
                exitjson(200, ['is_parent' => true,'uid' => $tenant->phone_id]);
            } else {
                $this->app->tenant->clearLogin();
                $this->app->tenant->setLogin($tenant->id);
                $this->app->tenant->setApps($apps->id);
                redirect($this->request->domain().'/tenant')->send();
                exit;
            }
        } catch (\Exception $e) {
            if(IS_POST) {
                exitjson(403, $e->getMessage());
            } else {
                $this->error($e->getMessage());
            }
        }
    }
}
