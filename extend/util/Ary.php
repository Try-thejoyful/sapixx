<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 常用数组工具
 */

namespace util;

class Ary
{

    /**
     * 删除数组中指定键值
     * @param  array $arr  要删除的数组
     * @return array
     */
    public static function array_values_unset(string $values, array $ary)
    {
        $ary_key = array_search($values, $ary);
        if ($ary_key !== false) {
            unset($ary[$ary_key]);
        }
        return $ary;
    }

    /**
     * 方法库-数组去除空值
     * @param string $arr  数组
     * @return array
     */
    public static function array_remove_empty($arr, $trim = true)
    {
        if (!is_array($arr)) {
            return false;
        }
        foreach ($arr as $key => $value) {
            if (is_array($value)) {
                self::array_remove_empty($arr[$key]);
            } else {
                $value = ($trim == true) ? trim($value) : $value;
                if ($value == "") {
                    unset($arr[$key]);
                } else {
                    $arr[$key] = $value;
                }
            }
        }
        return $arr;
    }

    /**
     * 多维数组删除相同的数组组合
     * @param  array $arr  要删除的数组
     * @return array
     */
    public static function unique_array($arr)
    {
        foreach ($arr as $k => $v) {
            $arr[$k] = serialize($v);
        }
        $arr = array_unique($arr);
        foreach ($arr as $k => $v) {
            $arr[$k] = unserialize($v);
        }
        return $arr;
    }
}
