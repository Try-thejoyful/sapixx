<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 简化扩展标签库
 */
namespace base\taglib;

use think\template\TagLib;

class Tag extends TagLib{

    /**
     * 定义标签列表
     */
    protected $tags   =  [
        'breads'   => ['attr' => 'isshwobread,value','close' => 0, 'expression' => true]
    ];

    /**
     * 后台面包屑导航
     */
    public function tagBreads(array $tag): string
    {
        $value  = isset($tag['value']) ? $this->autoBuildVar($tag['value']) : '$value';
        //开始处理面包屑
        $parseStr ='';
        $parseStr .='<?php if(!empty(' . $value . ')): ?>';
        $parseStr .= '<div class="docs-brand">';
        $parseStr .= '<ul class="breadcrumb">';
        $parseStr .='<?php foreach(' . $value . ' as $item): ?>';
        $parseStr .= '<li class="breadcrumb-item">';
        $parseStr .='<?php if(!empty($item["icon"])): ?>';
        $parseStr .=' <i class="icon bi-<?php echo $item["icon"];?>"></i>';
        $parseStr .= '<?php endif;?>';
        $parseStr .='<?php if(empty($item["url"])): ?>';
        $parseStr .=' <span class="c-not-allowed"><?php echo $item["name"];?></span>';
        $parseStr .='<?php else: ?>';
        $parseStr .=' <a href="<?php echo $item["url"];?>"><?php echo $item["name"];?></a>';
        $parseStr .= '<?php endif;?>';
        $parseStr .= '</li>';
        $parseStr .='<?php endforeach;?>';
        $parseStr .= '</ul>';
        $parseStr .= '</div>';
        $parseStr .= '<?php endif;?>';
        return $parseStr;
    }
}