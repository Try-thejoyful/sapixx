<?php
/**
 * @copyright   Copyright (c) 2018 https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 常用自定义函数库
 */
use think\Response;
use think\facade\Request;
use think\facade\Route;
use Ramsey\Uuid\Uuid as CreateUuid;

if (!function_exists('apidata')) {
    /**
    * 接口参数返回
    * @param mixed   $var  返回的数据
    * @param string  $msg  返回提示语,如果是数组就自动代替未返回的参数
    * @param integer $code 状态码 200
    * @return \think\response\Json
    */
    function apidata($code = 200,$msg = '',$var = []){
        switch ($code) {
            case 200:
                $error = '成功(Success)';
                break;
            case 202:
                $error = '成功(Success)';
                break;
            case 401:
                $error = '未授权(Unauthorized)';
                break;
            case 403:
                $error = '拒绝访问(Forbidden)';
                break;
            case 204:
                $error = '空内容(No Content)';
                break;
            default:
                $error = '失败(Fail)';
                break;
        }
        if(is_array($msg) || is_object($msg)){
            $var = $msg;
            $data['msg'] = $error;
        }else{
            $data['msg'] = empty($msg) ? $error : $msg;
        }
        if(isset($var['url'])){
            $data['url'] = $var['url'];
            unset($var['url']);
        }
        $data['code'] = $code;
        $data['data'] = $var;
        return $data;
    }
}

if (!function_exists('exitjson')) {
    /**
     * 接口参数返回
     * @param array   $var  返回的数据
     * @param string|array  $msg  返回提示语,如果是数组就自动代替未返回的参数
     * @param integer $code 状态码 200
     * @return \think\response\Json
     */
    function exitjson($code = 200,$msg = '',$var = []){
        exit(json_encode(apidata($code,$msg,$var)));
        die;
    }
}

if (!function_exists('enjson')) {
    /**
     * 接口参数返回
     * @param array   $var  返回的数据
     * @param string|array  $msg  返回提示语,如果是数组就自动代替未返回的参数
     * @param integer $code 状态码 200
     * @return \think\response\Json
     */
    function enjson($code = 200,$msg = '',$var = [],$type = 'json'){
        if($type == 'array'){
            return $var;
        }
        return Response::create(apidata($code,$msg,$var),$type,200);
    }
}

if (!function_exists('api')) {
    /**
     * Url生成
     * @param string      $url    路由地址
     * @param array       $vars   变量
     * @param bool|string $suffix 生成的URL后缀
     * @param bool|string $domain 域名
     * @return string
     */
    function api(string $url = '',array $vars = []): string
    {
        $vars = empty($vars) ? '' : '?'.http_build_query($vars);
        return Request::domain().'/'.$url.$vars;
    }
}


if (!function_exists('code')) {
    /**
     * 友好的调试打印方法
     * @param $var
     */
    function code($var, $exit = true)
    {
        $output = print_r($var, true);
        $output = "<pre>" . htmlspecialchars($output, ENT_QUOTES)."</pre>";
        echo $output;
        if ($exit) {
            exit();
        }
    }
}

if (!function_exists('getcode')) {
    /**
     * 生成随机数
     * @param int $limit 要生成的随机数长度
     **/
    function getcode($limit=4)
    {
        $rand_array = range(0,9);
        shuffle($rand_array);   //调用现成的数组随机排列函数
        return implode(null,array_slice($rand_array,0,$limit));
    }
}

if (!function_exists('en_code')) {
    /**
     * 生成邀请码
     * @param int $id 要加密换算的ID
    */
    function en_code($id)
    {
        static $source_string = 'E5FCDG3HQA4B1NOPIJ2RSTUV67MWX89KLYZ';
        $num = $id;
        $code = '';
        while ($num > 0) {
            $mod = $num % 35;
            $num = ($num - $mod) / 35;
            $code = $source_string[$mod].$code;
        }
        if (empty($code[3])) {
            $code = str_pad($code, 4, '0', STR_PAD_LEFT);
        }
        return $code;
    }
}

if (!function_exists('de_code')) {
    /**
     * 解密邀请码
    * @param string $code 要解密经过en_code函数加密ID
     */
    function de_code($code)
    {
        static $source_string = 'E5FCDG3HQA4B1NOPIJ2RSTUV67MWX89KLYZ';
        if (strrpos($code, '0') !== false) {
            $code = substr($code, strrpos($code, '0')+1);
        }
        $len = strlen($code);
        $code = strrev($code);
        $num = 0;
        for ($i=0; $i < $len; $i++) {
            $num += strpos($source_string, $code[$i]) * pow(35, $i);
        }
        return $num;
    }
}

if (!function_exists('en_phone')) {
    /**
      * 隐藏手机号中间四位
      * @param [type] $phone
      * @return 从第三个字符隐藏4个字符
      */
    function en_phone($phone,$s = 3,$d = 4)
    {
        return substr_replace($phone, '****',$s,$d);
    }
}

if (!function_exists('money')) {
    /**
     * 格式化钱保留小数点
     * @param float $amount
     */
    function money($amount)
    {
        $amount = round($amount,2);
        return sprintf("%01.2f", $amount);
    }
}

if (!function_exists('uuid')) {
    /**
     * 获取唯一ID
     *
     * @param intege $type 类型
     * @param intege $data 要计算的KEY数据
     * @param Boolean $hex 返回的字符是否带-风格符
     * @return void
     */
    function uuid(int $type = 1,$data = null)
    {
        switch ($type) {
            case 2: //基于DCE 
                $uuid = CreateUuid::uuid2(CreateUuid::DCE_DOMAIN_PERSON);
                break;
            case 3: //基于散列的MD5
                $uuid = CreateUuid::uuid3(CreateUuid::NAMESPACE_DNS, $data);
                break;
            case 4:  //流行的UUID,随机生成
                $uuid = CreateUuid::uuid4();
                break;
            case 5: //基于SHA1(不是很安全)
                $uuid = CreateUuid::uuid5(CreateUuid::NAMESPACE_DNS, $data);
                break;
            case 6:  //非标准UUID
                $uuid = CreateUuid::uuid6();
                break;
            default: //基于时间
                $uuid = CreateUuid::uuid1();
                //$uuid->getDateTime($uuid->toString())->format('Y-m-d H:i:s'));  //可以转回回时间格式
                break;
        }
        return $uuid->toString();
    }
}

if (!function_exists('order')) {
    /**
     * 订单号
     */
    function order_no($pre = '')
    {
        return $pre.\uuid\Intuuid::generateParticle();
    }
}

if (!function_exists('ids')) {
    /**
     * Ids 参数强制转换为整形
     * @param  string|array $array 要强制转换的参数是字符串1,2,3还是数组[1,2,3]
     * @param  bool $is_ary 返回是字符串1,2,3还是数组[1,2,3]
     * @return string
     */
    function ids($ids,$is_ary = false)
    {
        if(empty($ids)){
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
}