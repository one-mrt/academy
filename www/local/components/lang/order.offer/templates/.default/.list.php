<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use Lang\Css\Component as comp;
use Lang\Academy\Util as Academy;
use Lang\Main\Iblock\Util as Data;
?>

<?foreach($arResult['offer'] as $offer):?>
    <div class="w-100 d-f fd-c rg-0 bw-2 bs-s bc-w <?if($offer['selected'] == 'y'):?>bcr-008000<?else:?>bc-w<?endif;?> bcr-w r-8" id="comment<?=$offer['id']?>">

        <div class="w-100 pby-16 pix-16">
            <div class="<?=comp::get("row8")?> rg-16">

                <a href="<?=$offer['user']['url']?>" target="_blank" class="w-a <?=comp::get("col8")?> d-f">
                    <?if(!empty($offer['user'])):?>
                        <?=Data::getImageId($offer['user']['photo'], [
                            "title" => $offer['user']['name'],
                            "alt" => $offer['user']['name'],
                            "fetchpriority" => "high",
                            "class" => "w-40px h-40px r-100 oft-cv op-c",
                        ])?>
                    <?else:?>
                        <div class="w-40px h-40px bc-w r-100"></div>
                    <?endif?>
                </a>

                <div class="w-a md:w-8/12 <?=comp::get("col8")?> d-f fd-c rg-8">
                    <div class="w-100 d-f ai-c cg-8">
                        <div class="ws-nw f-12"><?=$offer['user']['name']?></div>
                        <div class="d-f ai-c cg-4 ftw-6 f-14" title="Рейтинг">
                            <div class="d-f c-e64231">
                                <svg width="16" height="16" viewBox="0 0 46 44" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M43.7378 17.2735L29.9638 15.2929L23.7816 2.77855L23.3333 1.8711L22.885 2.77855L16.7029 15.2929L2.92884 17.2735L1.92495 17.4179L2.65077 18.1262L12.6445 27.8799L10.2737 41.6248L10.1005 42.629L11.0007 42.1515L23.3333 35.6101L35.666 42.1515L36.5662 42.629L36.393 41.6248L34.0221 27.8799L44.0159 18.1262L44.7417 17.4179L43.7378 17.2735Z" stroke="#E64231"></path>
                                </svg>
                            </div>
                            <div><?=$offer['user']['score']?></div>
                        </div>
                        <div class="w-100 ta-l f-12 c-8c94a8"><?=$offer['date']?></div>
                    </div>

                    <di class="w-100 d-f cg-8">
                        <div class="f-12 c-8c94a8">
                            <span class=""><?=$offer['user']['count']?></span>
                            <span class=""><?=Academy::pluralize($offer['user']['count'], 'отзыв', 'отзыва', 'отзывов')?></span>
                        </div>
                        <div class="f-12 c-8c94a8">
                            <span class=""><?=$offer['user']['order']?></span>
                            <span class="">
                                <?=Academy::pluralize($offer['user']['order'], 'выполненный', 'выполненных', 'выполненных')?>
                                <?=Academy::pluralize($offer['user']['order'], 'заказ', 'заказа', 'заказов')?>
                            </span>
                        </div>
                    </di>

                    <?if(!empty($offer['comment'])):?>
                        <div class="w-100 f-12 md:f-14"><?=$offer['comment']?></div>
                    <?endif;?>
                </div>

                <div class="<?=comp::get("col8", 'fg-1 w-a', 'fg-0 w-100')?> d-f fd-c">
                    <div class="w-100 ta-r ftw-5 f-14 md:f-16 xl:f-18"><?=$offer['sum']?></div>
                </div>

            </div>
        </div>

        
        <?if($offer['preorder'] == 'y'):?>
            <?if($arResult['isCustomer'] == 'n'):?>
                <div class="w-100 pb-16 pix-16">
                    <div class="offer--timer w-100 d-f ai-c jc-e cg-12 fg-1">
                        <?if($offer['timeH'] > 0 || $offer['timeM'] > 0 || $offer['timeS'] > 0):?>
                            <div class="f-10 c-8c94a8 fg-0">
                                <span>Предложение действительно еще</span>

                                <span class="ws-nw f-14">
                                    <?=$offer['timeH'] >= 0 ? "<span class=\"offer--hour\">{$offer['timeH']}</span>" : 0?>:<?=$offer['timeM'] >= 0 ? "<span class=\"offer--minute\">{$offer['timeM']}</span>" : 0?>:<?=$offer['timeS'] >= 0 ? "<span class=\"offer--seconds\">{$offer['timeS']}</span>" : 0?>
                                </span>
                            </div>
                            <button class="answer--cancel <?=comp::get("btnOfferCancel")?> ws-nw">Отказываюсь</button>
                            <button class="answer--accept <?=comp::get("btnOfferAccept")?> ws-nw">Подтверждаю</button>
                        <?else:?>
                            <div class="f-10 c-8c94a8 fg-0">Предложение больше не действительно и скоро снимется</div>
                        <?endif?>
                    </div>
                </div>
            <?else:?>
                <div class="w-100 pb-16 pix-16">
                    <div class="offer--timer w-100 d-f ai-c cg-12 fg-1 jc-e">
                        <?if($offer['timeH'] > 0 || $offer['timeM'] > 0 || $offer['timeS'] > 0):?>
                            <div class="f-10 c-8c94a8">
                                <span>Если исполнитель не подтвердит выполнение заказа через</span>
                                <span class="ws-nw f-14">
                                    <?=$offer['timeH'] >= 0 ? "<span class=\"offer--hour\">{$offer['timeH']}</span>" : 0?>:<?=$offer['timeM'] >= 0 ? "<span class=\"offer--minute\">{$offer['timeM']}</span>" : 0?>:<?=$offer['timeS'] >= 0 ? "<span class=\"offer--seconds\">{$offer['timeS']}</span>" : 0?>
                                </span>    
                                <span>можно выбрать другого</span>
                            </div>
                            <div class="pby-4 pix-8 r-4 c-w bc-008000 bw-1 bs-s bcr-w f-12 tt-l ws-nw">На подтверждении</div>
                        <?else:?>
                            <div class="f-10 c-8c94a8 fg-0">Предложение больше не действительно и скоро снимется</div>
                        <?endif?>
                    </div>
                </div>
            <?endif;?>
        <?endif;?>

        <?if($offer['selected'] != 'y' && $offer['preorder'] != 'y' && empty($arResult['selected'])):?>
            <?if($arResult['isCustomer'] == 'y'):?>
                <div class="w-100 pb-16 pix-16">
                    <div class="w-100 d-f cg-12 fg-1 jc-e">
                        <button class="offer--cancel <?=comp::get("btnOfferCancel")?>">Отказаться</button>
                        <button class="offer--accept <?=comp::get("btnOfferAccept")?>">Принять</button>
                    </div>
                </div>
            <?elseif($arResult['isCustomer'] == 'n'):?>
                <div class="w-100 pb-16 pix-16">
                    <div class="w-100 d-f cg-12 fg-1 jc-e">
                        <button class="offer--withdraw <?=comp::get("btnOfferWithdraw")?>">Отозвать</button>
                    </div>
                </div>
            <?endif?>
        <?endif?>

        <?if($offer['selected'] == 'y'):?>
            <div class="w-100 pb-16 pix-16">
                <div class="w-100 fg-1 d-f ai-s jc-e">
                    <div class="pby-4 pix-8 r-4 c-w bc-008000 bw-1 bs-s bcr-008000 f-12 tt-l">Выбрано</div>
                </div>
            </div>
        <?endif?>
    </div>
<?endforeach;?>

<?if($arResult['nav']->getPageCount() > $arResult['nav']->getCurrentPage()):?>
    <div class="lang-offer--nav w-100 d-f jc-c">
        <button class="<?=comp::get("btnGreenSm")?>">Показать еще</button>
    </div>
<?endif;?>