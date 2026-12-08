<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Lang\Css\Component as comp;
use Lang\Main\Iblock\Util as Data;

$lang = Data::getLang();
$langBlog = "LangBlog{$lang}";
$langText = "LangText{$lang}";
$langService = "LangService{$lang}";
$langExample = "LangExample{$lang}";
$langReview = "LangReview{$lang}";

$service = Data::getSectionObject($langService, [
    'select' => [
        'NAME', 'UF_BAN', 'UF_SUM', 'UF_TIME', 'UF_ORIG', 'UF_GOST', 'UF_DOR',
        'UF_SRAV', 'UF_EDGE', 'UF_PRICE', 'UF_REV', 'UF_EXM', 'UF_STEP', 'UF_EDG',
        'UF_UNQ', 'UF_SEO', 'UF_FAQ', 'UF_ART'
    ],
    'filter' => ['CODE' => $arParams['section']]
]);
?>

<?if(!empty($service->getUfBan())):
    $infoListId = [];
    if(!empty($service->getUfSum())) {
        $infoListId[$service->getUfSum()] = ['FIELD_NAME' => 'UF_SUM', 'ENTITY_ID' => "IBLOCK_{$service->getIblockId()}_SECTION"];
    }
    if(!empty($service->getUfTime())) {
        $infoListId[$service->getUfTime()] = ['FIELD_NAME' => 'UF_TIME', 'ENTITY_ID' => "IBLOCK_{$service->getIblockId()}_SECTION"];
    }
    if(!empty($service->getUfOrig())) {
        $infoListId[$service->getUfOrig()] = ['FIELD_NAME' => 'UF_ORIG', 'ENTITY_ID' => "IBLOCK_{$service->getIblockId()}_SECTION"];
    }
    if(!empty($service->getUfGost())) {
        $infoListId[$service->getUfGost()] = ['FIELD_NAME' => 'UF_GOST', 'ENTITY_ID' => "IBLOCK_{$service->getIblockId()}_SECTION"];
    }
    if(!empty($service->getUfDor())) {
        $infoListId[$service->getUfDor()] = ['FIELD_NAME' => 'UF_DOR', 'ENTITY_ID' => "IBLOCK_{$service->getIblockId()}_SECTION"];
    }
    ?>
    <?$APPLICATION->IncludeComponent(
        "lang:block", "",
        ["elementId" => $service->getUfBan(), "infolistid"=>$infoListId,"path" => "service/detail/.banner.section.php"],
        false,['HIDE_ICONS' => 'Y']
    );?>
<?endif?>

<?if(!empty($service->getUfSrav())):?>
    <?$APPLICATION->IncludeComponent(
        "lang:block", "",
        ["sectionId" => $service->getUfSrav(),"path" => "service/detail/.risk.php"],
        false,['HIDE_ICONS' => 'Y']
    );?>
<?endif?>

<?if(!empty($service->getUfEdge())):?>
    <?$APPLICATION->IncludeComponent(
        "lang:block", "",
        ["sectionId" => $service->getUfEdge(),"path" => "service/detail/.edge.php"],
        false,['HIDE_ICONS' => 'Y']
    );?>
<?endif?>

<?if(!empty($service->getUfPrice())):?>
    <?$APPLICATION->IncludeComponent(
        "lang:block", "",
        ["sectionId" => $service?->getUfPrice(),"path" => "service/detail/.price.php"],
        false,['HIDE_ICONS' => 'Y']
    );?>
<?endif?>

<?$APPLICATION->IncludeComponent(
    "lang:block", "",
    ["elementsId" => $service?->getUfRev(),"path" => "service/detail/.review.php"],
    false,['HIDE_ICONS' => 'Y']
);?>

<?$APPLICATION->IncludeComponent(
    "lang:block", "",
    ["elementsId" => $service?->getUfExm(),"path" => "service/detail/.example.php"],
    false,['HIDE_ICONS' => 'Y']
);?>

<?$APPLICATION->IncludeComponent(
    "lang:block","",
    ["sectionId" => $service?->getUfStep(),"path" => "service/.step.work.bg.php"],
    false,['HIDE_ICONS' => 'Y']
);?>

<?$APPLICATION->IncludeComponent(
    "lang:block","",
    ["elementId" => $service?->getUfEdg(),"path" => "service/detail/.edge.2.php"],
    false,['HIDE_ICONS' => 'Y']
);?>

<?$APPLICATION->IncludeComponent(
    "lang:block","",
    ["elementId" => $service?->getUfUnq(),"path" => "service/detail/.unique.banner.php"],
    false,['HIDE_ICONS' => 'Y']
);?>

<?$APPLICATION->IncludeComponent(
    "lang:block","",
    ["elementId" => $service?->getUfSeo(),"path" => "main/.text.detail.php"],
    false,['HIDE_ICONS' => 'Y']
);?>

<?$APPLICATION->IncludeComponent(
    "lang:block","",
    ["sectionId" => $service?->getUfFaq(),"path" => "main/.faq.php"],
    false,['HIDE_ICONS' => 'Y']
);?>

<?$APPLICATION->IncludeComponent(
    "lang:block","",
    ["elementsId" => $service?->getUfArt(),"path" => "service/detail/.blog.php"],
    false,['HIDE_ICONS' => 'Y']
);?>

<?
$seo = Data::getSeoPropertySection($langService, $service->getId());

$APPLICATION->SetTitle(strip_tags($seo['ELEMENT_PAGE_TITLE']));
$APPLICATION->SetPageProperty("title", strip_tags($seo['ELEMENT_META_TITLE']));
$APPLICATION->SetPageProperty("description", strip_tags($seo['ELEMENT_META_DESCRIPTION']));
$APPLICATION->SetPageProperty("keywords", strip_tags($seo['ELEMENT_META_KEYWORDS']));
$APPLICATION->AddChainItem(strip_tags($service->getName()), "");
?>