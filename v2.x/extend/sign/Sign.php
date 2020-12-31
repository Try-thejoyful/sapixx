<?php
/**
 * 微信签名认证
 */
namespace sign;
use sign\WxException;

class Sign{

    /**
     * decryptCiphertext  AEAD_AES_256_GCM 解密加密后的证书内容得到平台证书的明文
     * sodium_crypto_aead_aes256gcm_decrypt >=7.2版本 
     * 去php.ini里面开启下libsodium扩展就可以，之前版本需要安装libsodium扩展，具体查看php.net
     * （ps.使用这个函数对扩展的版本也有要求哦，扩展版本 >=1.08）
     * @param $data
     * @param $key
     * @return string
     */
    public static function decryptCiphertext(array $data,string $key){
        $check_sodium_mod = extension_loaded('sodium'); 
        if($check_sodium_mod === false){ 
            echo '没有安装sodium模块';die; 
        } 
        $check_aes256gcm = sodium_crypto_aead_aes256gcm_is_available(); 
        if($check_aes256gcm === false){ 
            echo '当前不支持aes256gcm';die; 
        }
        $encryptCertificate = $data['encrypt_certificate'];                      //证书内容
        $ciphertext         = $encryptCertificate['ciphertext'];                 //加密后的证书内容;         
        $associated_data    = $encryptCertificate['associated_data'];            //加密证书的随机串,固定值:certificate; 
        $nonce              = $encryptCertificate['nonce'];                      //加密证书的随机串,加密证书的随机串
        return sodium_crypto_aead_aes256gcm_decrypt(base64_decode($ciphertext),$associated_data,$nonce,$key); 
    }

    /**
     * publicKeyEncrypt 对身份证等敏感信息加密
     * @param string $string
     * @return string
     * @throws WxException
     */
    public static function publicKeyEncrypt(string $string,string $publicKey){
        $crypted   = '';
        if ($publicKey) {
            $publicKeyResource = openssl_get_publickey($publicKey);
            $f = openssl_public_encrypt($string,$crypted,$publicKeyResource, OPENSSL_PKCS1_PADDING);
            openssl_free_key($publicKeyResource);
            if ($f) {
                return base64_encode($crypted);
            }
        }
        throw new WxException(20002);
    }
  
    /**
     * MakeSign 生成签名
     * @param $data
     * @param string $signType
     * @return string
     */
    public static function makeSign(array $data, $diy_key, $signType = 'HMAC-SHA256'){
        //签名步骤一：按字典序排序参数
        ksort($data);
        $string = self::toUrlParams($data);
        //签名步骤二：在string后加入KEY
        $string = $string . "&key=" . $diy_key;
        //签名步骤三：MD5加密或者HMAC-SHA256
        if ($signType == 'md5') {
            //如果签名小于等于32个,则使用md5验证
            $string = md5($string);
        } else {
            //是用sha256校验
            $string = hash_hmac("sha256", $string, $diy_key);
        }
        //签名步骤四：所有字符转为大写
        $result = strtoupper($string);
        return $result;
    }

    /**
     * ToUrlParams 格式化参数格式化成url参数
     * @param $data
     * @return string
     */
    public static function toUrlParams(array $data){
        $buff = "";
        foreach ($data as $k => $v) {
            if ($k != "sign" && $v !== "null" && $v !== "" && !is_null($v) && !is_array($v)) {
                $buff .= $k . "=" . $v . "&";
            }
        }
        $buff = trim($buff, "&");
        return $buff;
    }

    /**
     * 输出xml字符
     * @throws WxPayException
     **/
    public static function toXml($data){
        if (!is_array($data) || count($data) <= 0) {
            throw new WxException(30001);
        }
        $xml = "<xml>";
        foreach ($data as $key => $val) {
            if (is_numeric($val)) {
                $xml .= "<" . $key . ">" . $val . "</" . $key . ">";
            } else {
                $xml .= "<" . $key . "><![CDATA[" . $val . "]]></" . $key . ">";
            }
        }
        $xml .= "</xml>";
        return $xml;
    }

    /**
     * 将xml转为array
     * @param string $xml
     * @throws WxPayException
     */
    public static function fromXml($xml){
        if (!$xml) {
            throw new WxException(30000);
        }
        //将XML转为array
        //禁止引用外部xml实体
        libxml_disable_entity_loader(true);
        $xml_parser = xml_parser_create();
        if (!xml_parse($xml_parser, $xml, true)) {
            xml_parser_free($xml_parser);
            throw new WxException(30000);
        } else {
            $arr = json_decode(json_encode(simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA)), true);
        }
        return $arr;
    }

    /**
     * getMillisecond 获取毫秒级别的时间戳
     * @return float
     */
    public static function getMillisecond(){
        list($msec, $sec) = explode(' ', microtime());
        $msectime = (float)sprintf('%.0f', (floatval($msec) + floatval($sec)) * 1000);
        return $msectime;
    }

    /**
     * getRandChar 获取随机字符串
     * @param int $length
     * @return null|string
     */
    public static function getRandChar($length = 32){
        $str    = NULL;
        $strPol = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyz";
        $newStr = str_shuffle($strPol);
        $max    = strlen($strPol) - 1;
        for ($i = 0; $i < $length; $i++) {
            $str .= $newStr[mt_rand(0, $max)];
        }
        return $str;
    }
}
