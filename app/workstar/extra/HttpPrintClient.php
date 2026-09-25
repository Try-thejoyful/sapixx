<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 打印机
 */
namespace app\workstar\extra;
use poster\Poster;

class HttpPrintClient {

    /**
     * 合成新的图片
     * @param string $filename
     * @param mixed $obj
     * @return string
     */
    static function poster(string $filename, mixed $obj): string{
        list($bg_width, $bg_height) = getimagesize($obj['qrcodebg']);
        list($width, $height) = getimagesize($filename);
        $poster = new Poster($bg_width,$bg_height,[255,255,255]); //创建背景画布
        $poster->addImg($obj['qrcodebg'],[0,0],[$bg_width,$bg_height]); //添加
        $poster->addImg($filename,[$obj['x'],$obj['y']],[$width,$height]);
        $poster->render($filename,$obj['degree']);
        return $filename;
    }

    /**
     * 打印输出
     * @param string|null  $filename  文件名称
     * @param string|null  $path 文件路径
     * @param string|null  $apiKey   打印机Key
     * @param string|null  $memberCode 打印机memberCode
     * @param string|null  $deviceNo 打印机deviceNo
     * @param mixed  $obj  坐标信息
     * @param int|null $type 是否合成新图
     * @return mixed
     */
    public static function prints(?string $filename, ?string $path, ?string $apiKey, ?string $memberCode, ?string $deviceNo, mixed $obj, ?int $type = 0): mixed{
        $filename = $path.$filename;
        if($type == 3){
            $filename = self::poster($filename,$obj);
        }
        $copy = $path.'temp'.uuid().'.jpg';
        self::resize_image($filename,$copy);
        $text = self::pngToHex($copy,$obj);
        unlink($copy);
        $reqTime       = self::getMillisecond(); //请求时间
        $securityCode  = ''; //安全检验码
        $mode          = '2'; //打印类型
        $msgNo         = 'print'.uuid();     //订单编号
        $reprint       = 1; //是否验证订单编号，1：不验证订单编号，可重新打印订单
        $multi         = 0; //multi 是否多订单模式，默认0：为单订单模式，1：多订单模式，
        $msgDetail     = $text;
        $charset       = 4; //编码格式 （票据机型请选择 1：gb18030，标签机型请选择 4：utf-8）
        $securityCode = md5($memberCode.$deviceNo.$msgNo.$reqTime.$apiKey);
        $content['charset']      = $charset;
        $content['reqTime']      = $reqTime;
        $content['memberCode']   = $memberCode;
        $content['deviceNo']     = $deviceNo;
        $content['securityCode'] = $securityCode;
        $content['msgDetail']    = $msgDetail; // 打印内容
        $content['msgNo']        = $msgNo;
        // reprint 是否验证订单编号，1：不验证订单编号，可重新打印订单
        $content['reprint']      = $reprint;
        // multi 是否多订单模式，默认0：为单订单模式，1：多订单模式，
        // 多订单模式下 $msgDetail 为json格式，格式为{"ordernum001":"msgDetail001","ordernum002":"msgDetail002"}
        // 多订单模式下订单编号不能重复，必须填写。建议最大订单数为50
        $content['multi']       = $multi;
        $content['mode']        = $mode; // 打印类型
        $content['times']       = ''; // 打印联数
        return json_decode(self::request_post('http://api.poscom.cn:80/apisc/sendMsg',$content));
    }

    //毫秒时间戳
    static function getMillisecond(): float {
        list($t1, $t2) = explode(' ', microtime());
        return (float)sprintf('%.0f',(floatval($t1)+floatval($t2))*1000);
    }

    /**
     * 模拟post进行url请求
     * @param string $url
     * @param array $post_data
     * @return mixed
     */
    static function request_post(string $url = '', array $post_data = []): mixed {
        if (empty($url) || empty($post_data)) {
            return false;
        }
        $postUrl = $url;
        $curlPost = $post_data;
        $ch = curl_init();//初始化curl
        curl_setopt($ch, CURLOPT_URL,$postUrl);//抓取指定网页
        curl_setopt($ch, CURLOPT_HEADER, 0);//设置header
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);//要求结果为字符串且输出到屏幕上
        curl_setopt($ch, CURLOPT_POST, 1);//post提交方式
        curl_setopt($ch, CURLOPT_POSTFIELDS, $curlPost);
        $data = curl_exec($ch);//运行curl
        curl_close($ch);
        return $data;
    }

    //图片转换成指令
    static function pngToHex(string $file, mixed $obj): string{
        $bitStr = $hexStr = "";
        $fileType = mime_content_type($file);
        switch ($fileType) {
            case 'image/jpg':
                $im = imagecreatefromjpeg($file);
                break;
            case 'image/jpeg':
                $im = imagecreatefromjpeg($file);
                break;
            case 'image/gif':
                $im = imagecreatefromgif($file);
                break;
            case 'image/png':
                $im = ImageCreateFromPng($file);
                break;
            default:
                exitjson(403,'请输入图片地址');
                break;
        }
        $file_info = getimagesize($file);
        $width  = is_array($file_info) ? $file_info[0] : 0;
        $height = is_array($file_info) ? $file_info[1] : 0;
        $wModByte = ($width%8)==0 ? 0 : 8-($width%8);
        $hModByte = ($height%8)==0 ? 0 : 8-($height%8);
        if($width > 961 || $height > 2001) {
            exitjson(403,'图片宽高大于960px x 2000px');
        }
        $wPrintByte = ($width+$wModByte)/8;
        //$hPrintByte = ($height+$hModByte)/8;
        for ($y = 0; $y < $height; $y++){
            for ($x = 0; $x < $width; $x++){
                $rgb = imagecolorat($im, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $bitStr .= ($r+$g+$b)/3 >= 200 ? 0 : 1;
            }
            for ($x = 0; $x < $wModByte; $x++){
                $bitStr .= 0;
            }
        }
        for ($y = 0; $y < $hModByte; $y++){
            for ($x = 0; $x < $width+$wModByte; $x++){
                $bitStr .= 0;
            }
        }
        for ($i = 0; $i < strlen($bitStr); $i+=4){
            $bitTmp = substr($bitStr, $i, 4);
            $hexStr .= dechex(bindec($bitTmp));
        }
        $PW  = $obj['width'];
        $LL  = $obj['height']+50;
        $FOx = $obj['mx'];
        $FOy = $obj['my'];
        $test = '^XA';
        $test .= '^MCY^MTD^MD10^LT0^MMT^MNW^PW'.$PW.'^LL'.$LL.'^PR3^PMN^POI^JMA^LH0,0^LRN^CWA,E:MSUNG.FNT^CWB,E:MSUNG.FNT^CI28';
        $test .='^XZ';
        //echo '~DGGRAPHIC1,'. strlen($hexStr)/2 .','. $wPrintByte .',' . $hexStr;
        //优化图片指令大小
        $test .= '~DGGRAPHIC1,'. strlen($hexStr)/2 .','. $wPrintByte .',' . self::zebraCompress($hexStr);
        $test .= '^XA';
        $test .= '^FO'.$FOx.','.$FOy.'^XGGRAPHIC1';
        $test .= '^PQ1,0,1,Y';
        $test .= '^XZ';
        return $test;
    }

    /**
     * 转换打印编码
     * @param string $string
     * @return string
     */
    static function zebraCompress(string $string): string{
        $unitsArr = [0=>'', 1=>'G', 2=>'H', 3=>'I', 4=>'J', 5=>'K', 6=>'L', 7=>'M', 8=>'N', 9=>'O', 10=>'P', 11=>'Q', 12=>'R', 13=>'S', 14=>'T', 15=>'U', 16=>'V', 17=>'W', 18=>'X', 19=>'Y'];
        $tensArr  = [0=>'', 20=>'g', 40=>'h', 60=>'i', 80=>'j', 100=>'k', 120=>'l', 140=>'m', 160=>'n', 180=>'o', 200=>'p', 220=>'q', 240=>'r', 260=>'s', 280=>'t', 300=>'u', 320=>'v', 340=>'w', 360=>'x', 380=>'y'];
        $result = ''; //压缩结果
        $value  = ''; //当前统计数量的相同值
        $key = 0; //当前统计相同值的数量
        for ($i=0; $i<=strlen($string); $i++){
            if ($i==0){
                $value = substr($string, $i, 1);
                $key = 1;
                continue;
            }
            $tempEx = substr($string, $i-1, 1);
            $tempNow = substr($string, $i, 1);
            if ($tempEx===$tempNow){
                $key++;
                continue;
            }else{
                if ($key == 1){
                    $result .= $value;
                }elseif ($key <= 19){
                    $result .= $unitsArr[$key].$value;
                }elseif ($key <= 380){
                    $tens = intdiv($key, 20) * 20;
                    $units = ($key%20)==0 ? 0 : $key%20;
                    $result .= $tensArr[$tens].$unitsArr[$units].$value;
                }else{
                    $hundreds = '';
                    $keyTemp = $key;
                    do {
                        $hundreds .= $tensArr[380];
                        $keyTemp -= 380;
                    }while($keyTemp > 380);

                    $tens = intdiv($keyTemp, 20) * 20;
                    $units = ($keyTemp%20)==0 ? 0 : $keyTemp%20;
                    $result .= $hundreds.$tensArr[$tens].$unitsArr[$units].$value;
                }
                $value = $tempNow;
                $key = 1;
            }
        }
        return $result;
    }

    /**
     * 图片缩放
     * @param string $filename
     * @param string $copy
     * @param float $percent
     * @return string
     */
    static function resize_image(string $filename, string $copy, float $percent = 0.5): string{
        list($width, $height) = getimagesize($filename);
        $new_width  = intval($width * $percent);
        $new_height = intval($height * $percent);
        $image_p = imagecreatetruecolor($new_width,$new_height);
        $fileType = mime_content_type($filename);
        switch ($fileType) {
            case 'image/jpg':
                $image = imagecreatefromjpeg($filename);
                break;
            case 'image/jpeg':
                $image = imagecreatefromjpeg($filename);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($filename);
                break;
            case 'image/png':
                $image = ImageCreateFromPng($filename);
                break;
            default:
                exitjson(403,'请输入图片地址');
                break;
        }
        imagecopyresampled($image_p, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
        imagejpeg($image_p,$copy);
        return $copy;
    }
}