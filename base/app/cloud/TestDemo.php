<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 第三方App接入SAPI++认证实例代码
 */
declare(strict_types=1);

$token = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST['token'] : $_GETT['token'];
/**
 * $data['cloud_id']       = app unique id;
 * $data['cloud_host']     = request host;
 * $data['cloud_login_id'] = console login account id;
 * $data['cloud_expiry']   = app expiration timestamp;
 * $data['cloud_apps_id']  = app identifier (may be empty);
 * $data['terminal_uid']   = 你账号Created successfully后返回的UID; //初次请求创能账号,没有本参数,当主机和客户端账号同步后请求才有
 */
//账号认证
$data = deToken($token, 'host signing secret');
if(empty($data)) {
    return json_encode(['code' => 403,'message' => 'Authentication failed']);
}
###########################################
//每次登录请求2次,先POST请求返回登录方式与首次App初始化，GET请求后做自己系统等登录保存
// POST请求是账号同步
// GET请求是账号登录
###########################################
// 以下是认证 succeeded后的操作
// 账号登录步骤
/**
 * 第一步：POST请求,返回 succeeded参数（主机和客户端在首次请求中创建账号和App）
 * 第二步：根据POST请求 succeeded后返回的参数is_parent = true/false(判断是新tab还是Console内打开后台)
 * 第三步：URL的GEI请求请求,Validation passed后,进行Login successfulMessage保存
 */
//第一步/第二步,用于账号Message同步认证(POST请求认证通过后,会已GET请求方式进入)
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    /**
     * is_parent = true 顶层进入//管理框架内进入
     * uid  = 65565; 你创建的用户ID
     */
    $data = [
        'code'    => 200,   //Anything other than 200 is failure
        'message' => 'Notice',
        'is_parent' => true,   //非必须
        'data'    => [
            'uid' => 'your logged-in user id'
        ]
    ];
    return json_encode($data);
}
//第三分部：账号登录
if($_SERVER['REQUEST_METHOD'] === 'GET') {
    //你自己的账号认证Message
}
/**
 * $token 解密函数
 * @param  string  $token 加密的token
 * @param  string  $key 密匙(主机端提供)
 * @return bool|array
 */
function deToken($token, $key = '')
{
    $string = str_replace(['-','_',''], ['+','/','='], $token);
    $key_length  = 4;
    $public_key  = md5($key);
    $private_key = md5(substr($public_key, 0, 16));
    $crypt_key   = $private_key.md5($private_key.substr($string, 0, $key_length));
    $string = base64_decode(substr($string, $key_length));
    $string_length = strlen($string);
    $rndkey = [];
    for ($i = 0; $i <= 255; $i++) {
        $rndkey[$i] = ord($crypt_key[$i % strlen($crypt_key)]);
    }
    $box = range(0, 255);
    for ($j = $i = 0; $i < 256; $i++) {
        $j = ($j + $box[$i] + $rndkey[$i]) % 256;
        $tmp = $box[$i];
        $box[$i] = $box[$j];
        $box[$j] = $tmp;
    }
    $result = '';
    for ($a = $j = $i = 0; $i < $string_length; $i++) {
        $a = ($a + 1) % 256;
        $j = ($j + $box[$a]) % 256;
        $tmp = $box[$a];
        $box[$a] = $box[$j];
        $box[$j] = $tmp;
        $result .= chr(ord($string[$i]) ^ ($box[($box[$a] + $box[$j]) % 256]));
    }
    $decrypt_key = md5(substr($public_key, 16, 16));
    if ((substr($result, 0, 10) == 0 || (int)substr($result, 0, 10) - time() > 0) && substr($result, 10, 16) == substr(md5(substr($result, 26).$decrypt_key), 0, 16)) {
        parse_str(substr($result, 26), $param);
        return $param;
    }
    return false;
}
