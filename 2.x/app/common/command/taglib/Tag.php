<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 简化扩展标签库
 */
namespace app\common\command\taglib;
use think\template\TagLib;

class Tag extends TagLib{

    /**
     * 定义标签列表
     */
    protected $tags   =  [
        'imgs'     => ['attr' => 'name,action,num','close' => 0, 'expression' => true]
    ];

    /**
     * 这是一个闭合标签的简单演示
     */
    public function tagImgs(array $tag, string $content): string
    {
        $name   = isset($tag['name']) ? $this->autoBuildVar($tag['name']) : '[]';
        $action = isset($tag['action']) ? $this->autoBuildVar($tag['action']) : '$img';
        $num    = isset($tag['num']) ? $this->autoBuildVar($tag['num']) : 0;
        $num    = isset($tag['name']) ? $num : 1;
        $info   = explode(".",$name)[0];
        $parseStr = '<div class="columns" id="ui-imgs">';
        $parseStr .='<input type="hidden" id="ui-upload-num" value="'.$num.'" />';
        $parseStr .='<input type="hidden" name="img" id="ui-img-index" value="<?php echo ' . $action . '??"";?>">';
        $parseStr .='<div class="column col-auto c-hand ui-img img-add <?php if('.$num.' > 0  && !empty(' . $info . ') && count(' . $name . ') >= '.$num.'):echo "fn-hide"; endif;?>">';
        $parseStr .='    <div class="card w160 ui-upload">';
        $parseStr .='        <div class="card-image"><img class="img-responsive img-fit-cover card-upload" src="__PUBLIC__/ui-upload.png" /></div>';
        $parseStr .='        <div class="card-footer hide-md">';
        $parseStr .='            <div class="btn-group btn-group-block">';
        $parseStr .='                <button disabled type="button" class="btn btn-sm"><i class="icon icon-arrow-left"></i></button>';
        $parseStr .='                <button disabled type="button" class="btn btn-sm"><i class="icon icon-arrow-right"></i></button>';
        $parseStr .='                <button disabled type="button" class="btn btn-sm"><i class="icon icon-delete"></i></button>';
        $parseStr .='            </div>';
        $parseStr .='        </div>';
        $parseStr .='    </div>';
        $parseStr .='</div>';

        $parseStr .='<?php if(!empty(' . $info . ')  && is_array(' . $name . ')): ?>';
        $parseStr .='<?php foreach(' . $name . ' as $item): ?>';
        $parseStr .='   <div class="column col-auto c-hand ui-img">';
        $parseStr .='      <div class="card w160 <?php if(isset('.$action.') && $item == '.$action.'):echo "ui-img-action"; endif;?>">';
        $parseStr .='          <div class="card-image">';
        $parseStr .='              <input type="hidden" name="imgs[]" value="<?php echo $item;?>" />';
        $parseStr .='              <img class="img-responsive img-fit-cover card-upload" src="<?php echo $item;?>" onclick="selectImg(this)"/>';
        $parseStr .='          </div>';
        $parseStr .='          <div class="card-footer hide-md">';
        $parseStr .='              <div class="btn-group btn-group-block">';
        $parseStr .='                  <button type="button" class="btn btn-sm ui-img-left"><i class="icon icon-arrow-left"></i></button>';
        $parseStr .='                  <button type="button" class="btn btn-sm ui-img-right"><i class="icon icon-arrow-right"></i></button>';
        $parseStr .='                  <button type="button" class="btn btn-sm" onclick="viewImg(this)"><i class="icon icon-photo"></i></button>';
        $parseStr .='                  <button type="button" class="btn btn-sm ui-img-left" onclick="delImg(this)"><i class="icon icon-delete"></i></button>';
        $parseStr .='              </div>';
        $parseStr .='          </div>';
        $parseStr .='      </div>';
        $parseStr .='   </div>';
        $parseStr .='<?php endforeach;?>';
        //上传图片数量
        $parseStr .='<?php elseif(empty(' . $info . ') && !empty(' . $action . ')): ?>';
        $parseStr .='   <div class="column col-auto c-hand ui-img" style="width:160px;" >';
        $parseStr .='      <div class="card w160 ui-img-action">';
        $parseStr .='          <div class="card-image">';
        $parseStr .='              <input type="hidden" name="imgs[]" value="<?php  echo ' . $action . '??"";?>" />';
        $parseStr .='              <img class="img-responsive img-fit-cover card-upload ui-img-flag" src="<?php  echo ' . $action . '??"";?>" onclick="selectImg(this)"/>';
        $parseStr .='          </div>';
        $parseStr .='          <div class="card-footer hide-md">';
        $parseStr .='              <div class="btn-group btn-group-block">';
        $parseStr .='                  <button type="button" class="btn btn-sm ui-img-left"><i class="icon icon-arrow-left"></i></button>';
        $parseStr .='                  <button type="button" class="btn btn-sm ui-img-right"><i class="icon icon-arrow-right"></i></button>';
        $parseStr .='                  <button type="button" class="btn btn-sm" onclick="viewImg(this)"><i class="icon icon-photo"></i></button>';
        $parseStr .='                  <button type="button" class="btn btn-sm ui-img-left" onclick="delImg(this)"><i class="icon icon-delete"></i></button>';
        $parseStr .='              </div>';
        $parseStr .='          </div>';
        $parseStr .='      </div>';
        $parseStr .='   </div>';
        $parseStr .= '<?php endif;?>';
        $parseStr .='</div>';
        return $parseStr;
    } 
}