<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Lang\Css\Component as comp;
use Lang\Main\Iblock\Util as Data;
?>

<?if(!empty($arResult['service']) && !$arResult['service']->isEmpty()):?>
    <?foreach($arResult["service"] as $service):?>
        <div class="w-100 md:w-6/12 lg:w-4/12 <?=comp::get('setcol')?>">
            <a href="<?=Data::getDetailPageUrl($arResult['detailPage'], $service);//echo $service->getCode()?>"
                class="w-100 h-100 d-f fd-c rg-24 jc-s ai-c bc-w bw-1 bs-s bcr-c5c5c566 r-12 p-32 ta-c"
                <?=Data::iblockElementEditAddId($service)?>>

                <div class="d-f">
                    <?if(!empty($service->getSvg())):?>
                        <?=file_get_contents($_SERVER['DOCUMENT_ROOT'] . \CFile::GetPath($service->getSvg()->getValue()))?>
                    <?else:?>
                        <svg width="80" height="64" viewBox="0 0 80 64" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.659969 62.204C1.40393 63.324 2.65588 64 3.99981 64H63.997C65.5969 64 67.0449 63.048 67.6729 61.576L79.6723 33.576C79.9352 32.9677 80.0426 32.3036 79.9848 31.6435C79.9269 30.9833 79.7056 30.348 79.3409 29.7948C78.9762 29.2415 78.4795 28.7878 77.8956 28.4744C77.3118 28.1611 76.6591 27.9981 75.9965 28H71.9966V16C71.9966 11.588 68.4088 8 63.997 8H37.3783L27.1547 0H7.99963C3.58783 0 0 3.588 0 8V60H0.0279986C0.0190834 60.7806 0.238767 61.5467 0.659969 62.204ZM63.997 16V28H15.9993C14.3993 28 12.9514 28.952 12.3234 30.424L7.99963 40.516V16H63.997Z" fill="#21A78E"/></svg>
                    <?endif?>
                </div>

                <div class="f-20 md:f-18 xl:f-20 ftw-5 ls--1 tt-l ff-ud"><?=$service->getName()?></div>

                <?if(!empty($service->getPreviewText())):?>
                    <div class="f-14 md:f-12 xl:f-14 fg-1"><?=$service->getPreviewText()?></div>
                <?endif?>

                <?if(!empty($service->getSum()) && !empty($service->getSum()->getElement())):?>
                    <div class="lg:f-14 xl:f-18 ftw-6 d-f lg:fw-w xl:fw-nw cg-8 ff-ud">
                        <div class="">стоимость:</div>
                        <div class="c-21A78E ws-nw"><?=$service->getSum()->getElement()->getName()?></div>
                    </div>
                <?endif?>
            </a>
        </div>
    <?endforeach;?>

    <?if($arResult['nav']->getPageCount() > $arResult['nav']->getCurrentPage()):?>
        <div class="lang--nav w-100 d-f jc-c <?=comp::get('setcol')?>">
            <button class="<?=comp::get("btnGreenSm")?>">Показать еще</button>
        </div>
    <?endif;?>
<?else:?>
	<div class="w-100 <?=comp::get('setcol')?>"><?=$arResult['message']?></div>
<?endif?>