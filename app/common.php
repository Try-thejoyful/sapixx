<?php
/**
 * @copyright  Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 常用自定义函数库
 */
use think\Response;
use think\facade\Config;
use think\facade\Route;
use think\facade\Request;
use think\facade\Event;
use Ramsey\Uuid\Uuid;
use think\response\Json;

/**
 * 注册并监听事件
 * @param string $event 注册事件名称
 * @param string $appname 要执行事件的应用
 * @param mixed|null $param 参数
 * @return array
 */
function eventer(string $event, string $appname, mixed $param = null): array
{
    $class = ucfirst($event);
    $namespace = isset(array_flip(SYSAPP)[$appname]) ? "platform\\$class\\event\\$event" : "app\\$appname\\event\\$class";
    if(class_exists($namespace)) {
        Event::listen($event, $namespace);
        return Event::trigger($event, $param);
    }
    return [];
}

/**
 * 接口参数返回
 * @param integer $code 状态码 200
 * @param array|string $msg 返回提示语,如果是数组就自动代替未返回的参数
 * @param array $data
 * @return Json
 */
function exitjson(int $code = 200, array|string $msg = '', array $data = []): Json
{
    header('Content-Type: application/json; charset=utf-8');
    $json = json_encode(apidata($code, $msg, $data), JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        $json = json_encode(apidata(10001,'JSON编码失败',$data), JSON_UNESCAPED_UNICODE);
    }
    echo $json;
    exit;
}

/**
 * 接口参数返回
 * @param integer $code 状态码 200
 * @param string|array $msg 返回提示语,如果是数组就自动代替未返回的参数
 * @param array $data
 * @return Json
 */
function enjson(int $code = 200, $msg = '', $data = []): Json
{
    return Response::create(apidata($code, $msg, $data), 'json', 200);
}

/**
 * API Url生成
 * @param string $version
 * @param string $url 路由地址
 * @param array $vars 变量
 * @param bool|string $domain 域名
 * @return string
 */
function api(string $version = 'v1.0', string $url = '', array $vars = [], $domain = true): string
{
    if($version != 'service' && !preg_match('/(^v\d(\.(0|[1-9]\d?)){1,2}$)/', $version)) {
        abort(403, $version.' APIVersion Rules Error');
    }
    $domain = config('api.api_sub_domain') ?: $domain;
    return (string)Route::buildUrl($url, $vars)->domain($domain)->root('/api/'.$version);
}

/**
 * Url生成
 * @param string      $url    路由地址
 * @param array       $vars   变量
 * @param bool|string $domain 域名
 * @return string
 */
function apis(string $url = '', array $vars = [], $domain = true): string
{
    $domain = config('api.api_sub_domain') ?: $domain;
    return (string)Route::buildUrl($url, $vars)->domain($domain)->root('/apis');
}

/**
 * Url生成
 * @param string $url 路由地址
 * @param array $vars 变量
 * @param bool|string $domain 域名
 * @param string $client_name
 * @return string
 */
function web(string $url = '', array $vars = [], bool|string $domain = false, string $client_name = ''): string
{
    $appname = app()->http->getName();
    if ($key = array_search($appname, config('app.domain_bind'))) {
        isset($bind[$_SERVER['SERVER_NAME']]) && $domain = $_SERVER['SERVER_NAME'];
        $domain = is_bool($domain) ? $key : $domain;
    } else {
        $root   = '/web';
        $client = '';
        if(empty($client_name)) {
            $client = substr(Request::baseUrl(), 5, 6);
        } else {
            $config = app()->configs->client($client_name);
            if(empty($config->domain)) {
                $client = empty($config) ? '' : $config->id_code;
            } else {
                $domain = $config->domain;
                $root   = '';
            }
        }
        $url = $client.'/'.($url ?: Request::controller().'/'.Request::action());
    }
    return (string)Route::buildUrl($url, $vars)->domain($domain)->root($root??'');
}

/**
 * 扩展Url生成
 * @param string      $url    路由地址
 * @param array       $vars   变量
 * @param bool $domain 域名
 * @return string
 */
function plugurl(string $url = '', array $vars = [], bool $domain = true): string
{
    return (string)Route::buildUrl($url, $vars)->domain($domain)->root('/plugin');
}

/**
 * 扩展Url生成
 * @param string  $plugin     插件名称
 * @param bool    $only_reg   仅判断是否开通(子帐号也忽略权限)
 */
function is_plugin(string $plugin, $only_reg = false)
{
    return base\model\SystemPlugins::is_plugin($plugin, $only_reg);
}

/**
 * 友好的调试打印方法
 * @param $var
 * @param bool $exit
 */
function code($var, $exit = true)
{
    $output = print_r($var, true);
    $output = "<pre>" . htmlspecialchars($output, ENT_QUOTES) . "</pre>";
    echo $output;
    if ($exit) {
        exit();
    }
}

/**
 * 生成短信4位验证码
 * @param int $limit 要生成的随机数长度
 **/
function getcode($limit = 4)
{
    $rand_array = range(0, 9);
    shuffle($rand_array);   //调用现成的数组随机排列函数
    return implode('', array_slice($rand_array, 0, $limit));
}

/**
 * 格式化钱保留小数点
 * @param float $amount
 */
function money($amount): string
{
    $amount = round($amount, 2);
    return sprintf("%01.2f", $amount);
}

/**
 * 获取唯一ID
 * @param int $type 类型
 * @param int|string $data 要计算的KEY数据
 * @param bool $number 是否返回数字
 * @return string
 */
function uuid(int $type = 0, bool $number = false, int|string $data = ''): string
{
    if($type == 0) {
        $snowflake = new Godruoyi\Snowflake\Snowflake();
        return $data.$snowflake->id();
    }
    $uuid = match ($type) {
        1 => Uuid::uuid1(),
        2 => Uuid::uuid4(),
        3 => Uuid::uuid6(),
        4 => Uuid::uuid3(Uuid::NAMESPACE_DNS, $data),
        5 => Uuid::uuid5(Uuid::NAMESPACE_DNS, $data),
        default => Uuid::uuid7(),
    };
    return $number ? $uuid->getInteger()->toString() : $uuid->toString();
}

/**
 *  唯一ID正逆向改变
 * @param int|string $id 改变的ID
 * @param bool $operation 是否解ID
 * @param int $length 加密长度
 * @return int|string
 */
function idcode($id, bool $operation = true, int $length = 6): int|string
{
    try {
        $hashids = new Hashids\Hashids(config('api.jwt_salt'), $length, config('api.safeid_meta'));
        return $operation ? (int)$hashids->decode($id)[0] : $hashids->encode($id);
    } catch (\Exception $e) {
        abort(500, $e->getMessage());
    }
}

/**
 * 接口参数返回
 * @param array $var  返回的数据
 * @param string|array|object $msg 返回提示语,如果是数组就自动代替未返回的参数
 * @param integer $code 状态码 200
 * @return array
 */
function apidata(int $code = 200, string|array|object $msg = '', array $var = []): array
{
    $message  = Config::get('code');
    $error = $message[$code] ?? $message[10001];
    if (is_array($msg) || is_object($msg)) {
        $var = $msg;
        $data['message'] = $error;
    } else {
        $data['message'] = $msg ?: $error;
    }
    if (isset($var['url'])) {
        $data['url'] = $var['url'];
    }
    //控制返回的参数后台是否执行iframe父层
    if (isset($var['is_parent'])) {
        $data['is_parent'] = $var['is_parent'];
    }
    $data['code'] = $code;
    $data['data'] = $var;
    return $data;
}

/**
 * 模板过滤函数
 * @param string $content
 * @return string
 */
function htmlentities_view($content): string
{
    return html_entity_decode((string)$content);
}

/**
 * 请求默认过滤
 * @param string $content
 * @return string
 */
function htmlentities_request($content): string
{
    return strip_tags(htmlspecialchars(trim((string)$content)));
}
