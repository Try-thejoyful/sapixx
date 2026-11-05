<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 海报生成
 */
namespace poster;

use GdImage;
use InvalidArgumentException;
use RuntimeException;

class Poster
{
    /** @var GdImage 背景图（画布） */
    public GdImage $bg;

    /** @var string 默认字体文件 */
    protected string $fontFile;

    /**
     * 构造函数
     * @param int $w 宽度(px)
     * @param int $h 高度(px)
     * @param array $bg_color RGB color value
     */
    public function __construct(int $w, int $h, array $bg_color = [100, 150, 150])
    {
        if (!extension_loaded('gd')) {
            throw new RuntimeException('海报生成失败：未安装 GD 扩展');
        }
        $this->fontFile = __DIR__ . DIRECTORY_SEPARATOR . 'poster.otf';
        $this->createBg($w, $h, $bg_color);
    }

    /**
     * 填充画布背景
     * @param int $w 宽度(px)
     * @param int $h 高度(px)
     * @param array $bg_color [R,G,B] color value
     */
    protected function createBg(int $w, int $h, array $bg_color): void
    {
        if ($w <= 0 || $h <= 0) {
            throw new InvalidArgumentException('海报尺寸必须为正整数：' . $w . 'x' . $h);
        }
        $bg = imagecreatetruecolor($w, $h);
        if (!$bg instanceof GdImage) {
            throw new RuntimeException('海报画布创建失败：' . $w . 'x' . $h);
        }
        $this->bg = $bg;
        $rgb = $this->normalizeColor($bg_color);
        $color = imagecolorallocate($this->bg, $rgb[0], $rgb[1], $rgb[2]);
        if ($color === false) {
            throw new RuntimeException('海报背景色分配失败');
        }
        imagefill($this->bg, 0, 0, $color);
    }

    /**
     * 添加图片
     * @param string $img_path 图片路径（本地或网络）
     * @param array $xy 坐标[x坐标，y坐标]
     * @param array $size 尺寸[width, height]
     * @param int $degrees 旋转角度
     * @return $this
     */
    public function addImg(string $img_path, array $xy = [0, 0], array $size = [100, 100], int $degrees = 0)
    {
        $img = $this->createImageFromFile($img_path);
        if (!$img instanceof GdImage) {
            throw new RuntimeException('海报图片加载失败：' . $img_path);
        }

        if ($degrees % 360 !== 0) {
            $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
            $rotated = imagerotate($img, (float) $degrees, (int) $transparent);
            if (!$rotated instanceof GdImage) {
                throw new RuntimeException('海报图片旋转失败：' . $img_path);
            }
            $img = $rotated;
            imagealphablending($img, false);
            imagesavealpha($img, true);
        }

        // 旋转后尺寸会变化，必须按实际资源尺寸取样，避免透明区域错位
        $l_w = imagesx($img);
        $l_h = imagesy($img);
        $dstW = (int) ($size[0] ?? $l_w);
        $dstH = (int) ($size[1] ?? $l_h);
        if ($dstW <= 0 || $dstH <= 0) {
            throw new InvalidArgumentException('海报图片目标尺寸无效：' . $dstW . 'x' . $dstH);
        }

        imagecopyresized($this->bg, $img, (int) $xy[0], (int) $xy[1], 0, 0, $dstW, $dstH, $l_w, $l_h);
        return $this;
    }

    /**
     * 添加文字
     * @param string $text 文字
     * @param int $size 文字大小
     * @param array $xy 坐标[x坐标，y坐标]
     * @param array $color [R,G,B] color value
     * @param int $degrees 文字旋转角度
     * @param string $font_file 字体路径
     * @return $this
     */
    public function addText(string $text, int $size = 14, array $xy = [0, 0], array $color = [0, 0, 0], int $degrees = 0, string $font_file = '')
    {
        $font = $font_file !== '' ? $font_file : $this->fontFile;
        if (!is_file($font)) {
            throw new RuntimeException('海报字体文件不存在：' . $font);
        }
        if ($size <= 0) {
            throw new InvalidArgumentException('海报文字大小必须大于 0');
        }
        $rgb = $this->normalizeColor($color);
        $font_color = imagecolorallocate($this->bg, $rgb[0], $rgb[1], $rgb[2]);
        if ($font_color === false) {
            throw new RuntimeException('海报文字颜色分配失败');
        }
        $result = imagettftext($this->bg, $size, (float) $degrees, (int) $xy[0], (int) $xy[1], $font_color, $font, $text);
        if ($result === false) {
            throw new RuntimeException('海报文字写入失败：' . $text);
        }
        return $this;
    }

    /**
     * 输出图片
     * @param string $file_name 保存路径，留空表示直接向浏览器输出
     * @param int $degrees 旋转角度
     * @return bool 保存模式下返回是否保存成功
     */
    public function render(string $file_name = '', int $degrees = 0): bool
    {
        $img = $this->bg;
        if ($degrees % 360 !== 0) {
            $transparent = imagecolorallocatealpha($this->bg, 0, 0, 0, 127);
            $rotated = imagerotate($this->bg, (float) $degrees, (int) $transparent);
            if (!$rotated instanceof GdImage) {
                throw new RuntimeException('海报旋转失败');
            }
            $img = $rotated;
        }

        if ($file_name !== '') {
            $dir = dirname($file_name);
            if (!is_dir($dir)) {
                // 部分框架会把警告转异常，这里兜底后再统一抛业务异常
                try {
                    @mkdir($dir, 0755, true);
                } catch (\Throwable) {
                }
            }
            if (!is_dir($dir) || !is_writable($dir)) {
                throw new RuntimeException('海报保存目录不可写：' . $dir);
            }
            return imagepng($img, $file_name);
        }

        if (headers_sent($file, $line)) {
            throw new RuntimeException('海报输出失败：响应头已输出（' . $file . ':' . $line . '）');
        }
        header('Content-Type: image/png');
        imagepng($img);
        return true;
    }

    /**
     * 从图片文件创建 Image 资源（支持本地路径与网络地址）
     * @param string $file 图片文件，支持 url
     * @return GdImage|false 成功返回图片资源，失败返回 false
     */
    public function createImageFromFile(string $file): GdImage|false
    {
        if (preg_match('/^http(s)?:\/\//i', $file)) {
            // 网络图片先下载字节，避免依赖 allow_url_fopen 与远程 getimagesize 探测
            $content = $this->fetchRemote($file);
            if ($content === false) {
                return false;
            }
            return @imagecreatefromstring($content) ?: false;
        }

        if (!is_file($file) || !is_readable($file)) {
            return false;
        }

        $info = @getimagesize($file);
        $fileSuffix = strtolower((string) pathinfo($file, PATHINFO_EXTENSION));
        if (!$info) {
            // 后缀不可靠时按内容探测，避免误判导致的警告
            $content = @file_get_contents($file);
            return $content === false ? false : (@imagecreatefromstring($content) ?: false);
        }

        $theImage = match ($fileSuffix) {
            'jpeg', 'jpg' => @imagecreatefromjpeg($file),
            'png'        => @imagecreatefrompng($file),
            'gif'        => @imagecreatefromgif($file),
            'webp'       => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file) : false,
            'bmp'        => function_exists('imagecreatefrombmp') ? @imagecreatefrombmp($file) : false,
            default      => false,
        };
        if (!$theImage instanceof GdImage) {
            // 后缀与实际内容不符时按内容兜底解析
            $content = @file_get_contents($file);
            $theImage = $content === false ? false : (@imagecreatefromstring($content) ?: false);
        }
        return $theImage instanceof GdImage ? $theImage : false;
    }

    /**
     * 获取网络图片类型
     * @param string $url 网络图片url，支持不带后缀名url
     * @return string|false
     */
    public function getNetworkImgType(string $url): string|false
    {
        $ch = curl_init();
        if ($ch === false) {
            return false;
        }
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 3);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_exec($ch);
        $contentType = (string) (curl_getinfo($ch, CURLINFO_CONTENT_TYPE) ?? '');
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if (PHP_VERSION_ID < 80000) {
            curl_close($ch);
        } else {
            unset($ch);
        }
        if ($httpCode !== 200 || $contentType === '') {
            return false;
        }
        $type = explode('/', $contentType);
        return ($type[0] ?? '') === 'image' ? strtolower($type[1] ?? '') ?: false : false;
    }

    /**
     * 下载网络图片内容
     * @param string $url
     * @return string|false
     */
    protected function fetchRemote(string $url): string|false
    {
        $ch = curl_init();
        if ($ch === false) {
            return false;
        }
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $content = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if (PHP_VERSION_ID < 80000) {
            curl_close($ch);
        } else {
            unset($ch);
        }
        return ($httpCode === 200 && is_string($content)) ? $content : false;
    }

    /**
     * 颜色数组归一化，避免越界值触发 warning
     * @param array $color
     * @return array{0:int,1:int,2:int}
     */
    protected function normalizeColor(array $color): array
    {
        return [
            max(0, min(255, (int) ($color[0] ?? 0))),
            max(0, min(255, (int) ($color[1] ?? 0))),
            max(0, min(255, (int) ($color[2] ?? 0))),
        ];
    }
}
