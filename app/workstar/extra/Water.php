<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 水印
 */
namespace app\workstar\extra;

class Water
{
    public static function setWater($url){
        if(preg_match("/^http(s)?:\\/\\/.+/",$url)){
            $array = explode('res/',$url);
            $path = PATH_RES.str_replace('/',DS,$array[1]);
        }else{
            $path = $url;
        }
        //创建图片的实例
        $dst = imagecreatefromstring(file_get_contents($path));

        //打上文字
        $font  = PATH_STATIC.'workstar/webfont.ttf';//字体
        $black = imagecolorallocate($dst, 0x00, 0x00, 0x00);//字体颜色
        imagefttext($dst, 13, 0, 20, 20, $black, $font, date("Y-m-d H:i:s"));

        //输出图片
        list($dst_w, $dst_h, $dst_type) = getimagesize($path);
        switch ($dst_type) {
            case 1://GIF
                header('Content-Type: image/gif');
                imagegif($dst,$path);
                break;
            case 2://JPG
                header('Content-Type: image/jpeg');
                imagejpeg($dst,$path);
                break;
            case 3://PNG
                header('Content-Type: image/png');
                imagepng($dst,$path);
                break;
            default:
                break;
        }
        imagedestroy($dst);
    }
}