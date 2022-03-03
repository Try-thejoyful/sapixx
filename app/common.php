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
use think\route\Url as UrlBuild;
use Ramsey\Uuid\Uuid;
use Godruoyi\Snowflake\Snowflake;

/**
 * 接口参数返回
 * @param array   $var  返回的数据
 * @param string|array  $msg  返回提示语,如果是数组就自动代替未返回的参数
 * @param integer $code 状态码 200
 * @return \think\response\Json
 */
function exitjson($code = 200, $msg = '', $data = [])
{
    header('Content-type:application/json;charset=utf-8');
    exit(json_encode(apidata($code, $msg, $data)));
}

/**
 * 接口参数返回
 * @param array   $var  返回的数据
 * @param string|array  $msg  返回提示语,如果是数组就自动代替未返回的参数
 * @param integer $code 状态码 200
 * @return \think\response\Json
 */
function enjson($code = 200, $msg = '', $data = [])
{
    return Response::create(apidata($code, $msg, $data),'json',200);
}

/**
 * API Url生成
 * @param string      $url    路由地址
 * @param array       $vars   变量
 * @param bool|string $domain 域名
 * @return UrlBuild
 */
function api(string $version = '1.0',string $url = '', array $vars = [], $domain = false): UrlBuild
{
    return Route::buildUrl($url, $vars)->domain($domain)->root('/api/v'.$version);
}


/**
 * Url生成
 * @param string      $url    路由地址
 * @param array       $vars   变量
 * @param bool|string $domain 域名
 * @return UrlBuild
 */
function apis(string $url = '', array $vars = [], $domain = false): UrlBuild
{
    return Route::buildUrl($url, $vars)->domain($domain)->root('/apis');
}


/**
 * 友好的调试打印方法
 * @param $var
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
    $rand_array = range(0,9);
    shuffle($rand_array);   //调用现成的数组随机排列函数
    return implode('', array_slice($rand_array, 0, $limit));
}

/**
 * 隐藏手机号中间四位
 * @param string $phone
 * @return 从第三个字符隐藏4个字符
 */
function en_phone(string $phone, $s = 3, $d = 4)
{
    return substr_replace($phone, '****', $s, $d);
}

/**
 * 格式化钱保留小数点
 * @param float $amount
 */
function money($amount)
{
    $amount = round($amount, 2);
    return sprintf("%01.2f", $amount);
}

/**
 * 生成邀请码
 * @param int $id 要加密换算的唯一ID
 */
function en_invite_code($id)
{
    static $source_string = 'E5FCDG3HQA4B1NOPIJ2RSTUV67MWX89KLYZ';
    $num  = $id;
    $code = '';
    while ($num > 0) {
        $mod  = $num % 35;
        $num  = ($num - $mod) / 35;
        $code = $source_string[$mod] . $code;
    }
    if (empty($code[3])) {
        $code = str_pad($code, 4, '0', STR_PAD_LEFT);
    }
    return $code;
}

/**
 * 解密邀请码
 * @param string $code 要解密经过en_code函数加密ID
 */
function de_invite_code($code)
{
    static $source_string = 'E5FCDG3HQA4B1NOPIJ2RSTUV67MWX89KLYZ';
    if (strrpos($code, '0') !== false) {
        $code = substr($code, strrpos($code, '0') + 1);
    }
    $len  = strlen($code);
    $code = strrev($code);
    $num  = 0;
    for ($i = 0; $i < $len; $i++) {
        $num += strpos($source_string, $code[$i]) * pow(35, $i);
    }
    return $num;
}

/**
 * 获取唯一ID
 * @param int  $type 类型
 * @param int  $data 要计算的KEY数据
 * @param bool $number 是否返回数字
 * @return void
 */
function uuid($type = 0,$number = false,$data = '',)
{
    switch ($type) {
        case 1: //基于时间
            $uuid = Uuid::uuid1();
            break;
        case 2:  //随机
            $uuid = Uuid::uuid4();
            break;
        case 3:  //基于主机ID、序列号
            $uuid = Uuid::uuid6();
            break;
        case 4: //基于散列的MD5(不建议加密敏感数据)
            $uuid = Uuid::uuid3(Uuid::NAMESPACE_DNS, $data);
            break;
        case 5: //基于SHA1(不建议加密敏感数据)
            $uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $data);
            break;
        default: //基于时间
            $snowflake = new Snowflake;
            return $data.$snowflake->id();
            break;
    }
    return $number ? $uuid->getInteger()->toString() : $uuid->toString();
}

/**
 * Ids 参数强制转换为整形
 * @param  string|array $array  要强制转换的参数是字符串1,2,3还是数组[1,2,3]
 * @param  bool         $is_ary 返回是字符串1,2,3还是数组[1,2,3]
 * @return string|array
 */
function ids($ids, $is_ary = false)
{
    if (empty($ids)) {
        return $is_ary ? [] : '';
    }
    if (is_array($ids)) {
        $ids_ary = $ids;
    } else {
        $ids_ary = explode(',', trim($ids, ','));
    }
    $id_array = [];
    foreach ($ids_ary as $key => $value) {
        $id_array[$key] = intval($value);
    }
    return $is_ary ? $id_array : implode(',', $id_array);
}

/**
 * 接口参数返回
 * @param mixed   $var  返回的数据
 * @param string  $msg  返回提示语,如果是数组就自动代替未返回的参数
 * @param integer $code 状态码 200
 * @return \think\response\Json
 */
function apidata($code = 200, $msg = '',$var = [])
{
    $message  = Config::get('code');
    $error = $message[(int)$code] ?? $message[10001];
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