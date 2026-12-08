<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Lang\Css\Component as comp;
use Lang\Main\Iblock\Util as Data;

$templatePath = $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH;
?>

<section class="w-100">
    <div class="lang--items <?=comp::get('container')?> d-f fd-c rg-32 o-2">
        <div class="<?=comp::get("row")?> rg-32">
            <?$APPLICATION->IncludeComponent("lang:service.section","",[],false, ['HIDE_ICONS' => 'Y']);?>
        </div>
    </div>
</section>

<script><?=file_get_contents("{$templatePath}/js/main/pagepag.js")?></script>
<script>new LG.PagePag()</script>
