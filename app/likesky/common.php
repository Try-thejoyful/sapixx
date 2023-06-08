<?php
/**
 * 处理搜索关键字
 * @param  string $keyword 要解析的关键字（输入商品关键字/@货号/#编号）
 * @return array ['type' => 类型,'keyword' => 关键字];
 */
function skeyword(string $keyword = null)
{
    if(empty($keyword)) {
        return false;
    }
    $str_first  = mb_substr($keyword, 0, 1, 'utf-8');
    $type = 0; //默认标题关键词
    switch ($str_first) {
        case '@':
            $type = 1; //货号
            break;
        case '#':
            $type = 2; //商品编号
            break;
        case '*':
            $type = 3; //商品栏目
            break;
    }
    if($type) {
        $keyword  = mb_substr($keyword, 1, null, 'utf-8');
        if(empty($keyword)) {
            return false;
        }
    }
    return ['type' => $type,'keyword' => $keyword];
}


/**
* 全角转半角
* @param string $str
* @return string
**/
if (!function_exists('sbc2Dbc')) {
    function sbc2Dbc($str)
    {
        $arr = [
            '０'=>'0', '１'=>'1', '２'=>'2', '３'=>'3', '４'=>'4','５'=>'5', '６'=>'6', '７'=>'7', '８'=>'8', '９'=>'9',
            'Ａ'=>'A', 'Ｂ'=>'B', 'Ｃ'=>'C', 'Ｄ'=>'D', 'Ｅ'=>'E','Ｆ'=>'F', 'Ｇ'=>'G', 'Ｈ'=>'H', 'Ｉ'=>'I', 'Ｊ'=>'J',
            'Ｋ'=>'K', 'Ｌ'=>'L', 'Ｍ'=>'M', 'Ｎ'=>'N', 'Ｏ'=>'O','Ｐ'=>'P', 'Ｑ'=>'Q', 'Ｒ'=>'R', 'Ｓ'=>'S', 'Ｔ'=>'T',
            'Ｕ'=>'U', 'Ｖ'=>'V', 'Ｗ'=>'W', 'Ｘ'=>'X', 'Ｙ'=>'Y','Ｚ'=>'Z', 'ａ'=>'a', 'ｂ'=>'b', 'ｃ'=>'c', 'ｄ'=>'d',
            'ｅ'=>'e', 'ｆ'=>'f', 'ｇ'=>'g', 'ｈ'=>'h', 'ｉ'=>'i','ｊ'=>'j', 'ｋ'=>'k', 'ｌ'=>'l', 'ｍ'=>'m', 'ｎ'=>'n',
            'ｏ'=>'o', 'ｐ'=>'p', 'ｑ'=>'q', 'ｒ'=>'r', 'ｓ'=>'s', 'ｔ'=>'t', 'ｕ'=>'u', 'ｖ'=>'v', 'ｗ'=>'w', 'ｘ'=>'x',
            'ｙ'=>'y', 'ｚ'=>'z',
            '（'=>'(', '）'=>')', '〔'=>'(', '〕'=>')', '【'=>'[','】'=>']', '〖'=>'[', '〗'=>']', '“'=>'"', '”'=>'"',
            '‘'=>'\'', '’'=>'\'', '｛'=>'{', '｝'=>'}', '《'=>'<','》'=>'>','％'=>'%', '＋'=>'+', '—'=>'-', '－'=>'-',
            '～'=>'~','：'=>':', '。'=>'.', '、'=>',', '，'=>',', '、'=>',',  '；'=>';', '？'=>'?', '！'=>'!', '…'=>'-',
            '‖'=>'|', '”'=>'"', '’'=>'`', '‘'=>'`', '｜'=>'|', '〃'=>'"','　'=>' ', '×'=>'*', '￣'=>'~', '．'=>'.', '＊'=>'*',
            '＆'=>'&','＜'=>'<', '＞'=>'>', '＄'=>'$', '＠'=>'@', '＾'=>'^', '＿'=>'_', '＂'=>'"', '￥'=>'$', '＝'=>'=',
            '＼'=>'\\', '／'=>'/'
        ];
        return strtr($str, $arr);
    }
}

if (!function_exists('weapp_dehtml')) {
    /**
     * 把HTML实体转换为HTML可视标签
     */
    function weapp_dehtml($str)
    {
        $str = htmlspecialchars_decode(html_entity_decode($str, ENT_QUOTES, 'UTF-8'));
        return strip_tags(str_replace('<img', '<img class="img"', $str), "<b><strong><img><br><p><u><em><span><li><ul><ol>");
    }
}
