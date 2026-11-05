<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 常用目录与文件
 */
namespace util;

class Dir
{
    /**
     * 检测目录权限
     * @param  string $path [当前判断目录]
     * @return bool [是否存在或有权限]
     */
    public static function isDirs(string $path): bool
    {
        return is_dir($path) && is_writable($path);
    }

    /**
     * 创建文件夹
     * @param string $path
     * @param int $mode
     * @return bool
     */
    public static function mkDirs(string $path, int $mode = 0777): bool
    {
        try {
            if (self::isDirs($path)) {
                return true;
            }
            //目录已存在但不可写,直接失败,避免 mkdir 抛出警告
            if (is_dir($path)) {
                return false;
            }
            return @mkdir($path, $mode, true) || is_dir($path);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * 创建文件
     * @param string $path
     * @param string $filecontent
     * @return bool
     */
    public static function mkFiles(string $path, string $filecontent): bool
    {
        try {
            return @file_put_contents($path, $filecontent) !== false;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * 删除文件,如果删除后目录为空,则删除当前空目录
     * @param string $files
     * @return bool
     */
    public static function rmFiles(string $files): bool
    {
        try {
            $dir = dirname($files);
            if (is_file($files) || is_link($files)) {
                if (!@unlink($files)) {
                    return false;
                }
            }
            if ($dir === PATH_STORAGE || !is_dir($dir)) {
                return false;
            }
            $entries = @scandir($dir);
            if (!is_array($entries) || count($entries) > 2) {
                return false;
            }
            //只剩 '.' 与 '..' 视为空目录
            return count($entries) === 2 && @rmdir($dir);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * 删除文件夹(含下面所有文件)
     * @param string $dirname 目录
     * @param bool $withself 是否删除自身
     * @return bool
     */
    public static function rmDirs(string $dirname, bool $withself = true): bool
    {
        try {
            if (!is_dir($dirname)) {
                return false;
            }
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($dirname, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($files as $fileinfo) {
                /** @var \SplFileInfo $fileinfo */
                $path = $fileinfo->getPathname();
                $ok   = $fileinfo->isDir() ? @rmdir($path) : @unlink($path);
                if (!$ok) {
                    return false;
                }
            }
            return $withself ? @rmdir($dirname) : true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * 复制文件夹
     * @param string $source 源文件夹
     * @param string $dest 目标文件夹
     * @return bool
     */
    public static function copyDirs(string $source, string $dest): bool
    {
        try {
            if (!is_dir($source)) {
                return false;
            }
            if (!is_dir($dest) && !@mkdir($dest, 0755, true) && !is_dir($dest)) {
                return false;
            }
            $sourcePath = str_replace('\\', '/', realpath($source) ?: $source);
            $sourceLen  = strlen(rtrim($sourcePath, '/'));
            $destPath   = rtrim($dest, '\\/');
            $iterator   = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::SELF_FIRST
            );
            foreach ($iterator as $item) {
                /** @var \SplFileInfo $item */
                $pathname = str_replace('\\', '/', $item->getPathname());
                $relative = str_replace('/', DS, ltrim(substr($pathname, $sourceLen), '/'));
                if ($relative === '') {
                    continue;
                }
                $target = $destPath . DS . $relative;
                if ($item->isDir()) {
                    if (!is_dir($target) && !@mkdir($target, 0755, true) && !is_dir($target)) {
                        return false;
                    }
                } elseif (!@copy($item->getPathname(), $target)) {
                    return false;
                }
            }
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * 取得文件扩展名
     * @param string $file 文件名
     * @return string
     */
    public static function getExt(string $file): string
    {
        return pathinfo($file, PATHINFO_EXTENSION);
    }

    /**
     * 搜索给定地址下目录列表
     * @param string $dir 路径
     * @param array $except 排除项
     * @return array
     */
    public static function getDir(string $dir, array $except = []): array
    {
        $dirArray = [];
        if (!is_dir($dir)) {
            return $dirArray;
        }
        try {
            $handle = @opendir($dir);
            if ($handle === false) {
                return $dirArray;
            }
            $i = 0;
            while (($file = readdir($handle)) !== false) {
                //去掉"."、".."、".htaccess"、排除项以及带"."后缀的文件
                if (
                    $file === '.' || $file === '..' || $file === '.htaccess'
                    || in_array($file, $except, true)
                    || strpos($file, '.') !== false
                ) {
                    continue;
                }
                $dirArray[$i++] = $file;
            }
            closedir($handle);
        } catch (\Throwable $e) {
            return $dirArray;
        }
        return $dirArray;
    }

    /**
     * 读写文件内容
     * @param string $path 文件路径
     * @param string $body 文件内容
     * @return string|bool
     */
    public static function fileBody(string $path, string $body = ''): string|bool
    {
        try {
            if ($body === '') {
                if (!is_file($path)) {
                    return false;
                }
                $content = @file_get_contents($path);
                return $content === false ? false : $content;
            }
            if (!self::mkDirs(dirname($path))) {
                return false;
            }
            if (@file_put_contents($path, $body) === false) {
                return false;
            }
            $content = @file_get_contents($path);
            return $content === false ? false : $content;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
