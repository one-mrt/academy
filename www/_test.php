<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Главная");


use Bitrix\Im\Chat;
use Bitrix\Main\Loader;
use Bitrix\Im\V2\Chat as v2Chat;
use Bitrix\Im\V2\Message;
use Bitrix\Main\UserTable;
use Bitrix\Sale\Order as bxOrder;
use Bitrix\Sale\OrderBase;
use Lang\Css\Component as comp;
use Lang\Main\Iblock\Util as Data;
use \Bitrix\Im\Bot\Keyboard;

use Lang\Academy\Order;

use Bitrix\Main\ORM\EventManager;
use Bitrix\Main\ORM\Data\DataManager;


use Bitrix\Main\ORM\Query\Join;
use Bitrix\Main\ORM\Query\Query;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\Type\DateTime;

Loader::includeModule('im');
Loader::includeModule('sale');
Loader::includeModule('lang.academy');

// =========================


$langService = "LangService{$lang}";
$langExample = "LangExample{$lang}";
$langReview = "LangReview{$lang}";

$service = Data::getSectionObject("LangService", ['select' => ['ID'], 'filter' => ['CODE' => 'diplomnaya-rabota']]);
echo $service->getId();


$service = Data::getSectionsObject($langService, [
    'select' => [
        'NAME', 'UF_BAN', 'UF_SUM', 'UF_TIME', 'UF_ORIG', 'UF_GOST', 'UF_DOR',
        'UF_SRAV', 'UF_EDGE', 'UF_PRICE', 'UF_REV', 'UF_EXM', 'UF_STEP', 'UF_EDG',
        'UF_UNQ', 'UF_SEO', 'UF_FAQ', 'UF_ART'
    ],
    'filter' => ['CODE' => 'diplomnaya-rabota']
]);

$service->getName();


// $messageId = \CIMChat::AddMessage([
//     'TO_CHAT_ID'   => "154",
//     'FROM_USER_ID' => 1,
//     'MESSAGE'      => '<a class="d-f" href="/">Кнопка</a>',
//     'MESSAGE_OUT'      => '<a class="d-f" href="/">Кнопка</a>',
// ]);

// $keyboard = [
//     [
//         'TEXT' => '№155',
//         'LINK' => '/lk/order/185-khromaya-loshad/',
//         'BG_COLOR' => '#724A98',
//         'TEXT_COLOR' => '#FFF',
//         'DISPLAY' => 'LINE'
//     ],
//     // ['TEXT' => 'Ещё кнопка',   'LINK' => 'https://example.ru/other/'],
//     // ['TYPE' => 'NEWLINE'], // перенос на новую строку
//     // ['TEXT' => 'В одну строку с соседкой', 'LINK' => 'https://example.ru/', 'DISPLAY' => 'LINE'],
// ];

// $chat = v2Chat::getInstance(154);
// $message = (new Message())
//     ->setChat($chat)
//     ->setAuthorId(7)
//     ->setMessage('[url=https://work.acm.tw1.su/experts/acmhelp/]Мария Ковалева[/url] создал(а) заказ [url=/lk/order/185-khromaya-loshad/]№185[/url]')
//     ->setKeyboard($keyboard);

// $result = $chat->sendMessage($message);

// if (!$result->isSuccess()) {
//     error_log('Send failed: ' . implode(', ', $result->getErrorMessages()));
//     return null;
// } else {
//     echo '<pre>', print_r($result->getMessageId(), 1), '</pre>';
// }

// $chat = v2Chat::getInstance(154);
// $message = $chat->getMessage(2098);
// // $result = $chat->pinMessage((int)2098);

// $result = $message->pin();
// if (!$result->isSuccess()) {
//     error_log('Pin failed: ' . implode(', ', $result->getErrorMessages()));
//     return false;
// }

// if(!function_exists('curlPostTng'))
// {
//     function curlPostTng($url = "", $json = [])
//     {
//         $serverTng = "https://https://register.luciano.ru/staffapi";
//         $url = "{$serverTng}{$url}";

//         $headers = [];
//         $headers[]  = 'Content-Type: application/json';
//         $JSON = json_encode($json);
//         $curl = curl_init();

//         // echo $url;
            
//         curl_setopt($curl, CURLOPT_URL, $url);
//         curl_setopt($curl, CURLOPT_POSTFIELDS, $JSON);
//         curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
//         curl_setopt($curl, CURLOPT_ENCODING, '');
//         curl_setopt($curl, CURLOPT_MAXREDIRS, 10);
//         curl_setopt($curl, CURLOPT_TIMEOUT, 0);
//         curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
//         curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
//         curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
//         curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

//         $returnJson = curl_exec($curl);
//         // curl_close($curl);

//         return json_decode($returnJson, true);
//     }
// }


// $appId = "a2ebfcf0-61db-401a-a74d-7fcad7cdba55";
// $jsonSession = [
// 	'app_id' => $appId,
// 	'username' => "samat",
// 	'password' => "YAZyaZwQn*&*ccNQnMxETRJtR3#+2Y*F", // "xOPlduxTt",
// ];
// $urlSession = "/signin?app_id={$appId}&username={$jsonSession['username']}&password={$jsonSession['password']}";

// $sessionTng = curlPostTng($urlSession, $jsonSession);

// // echo "Сессия";
// echo '<pre>', print_r($sessionTng, 1), '</pre>';

// ========================

// EventManager::getInstance()->addEventHandler(
//     Bitrix\Iblock\Elements\ElementLangReviewTable::class,
//     DataManager::EVENT_ON_AFTER_ADD,
//     [Lang\Academy\ReviewRating::class, 'onAfterAddReview']
// );

// EventManager::getInstance()->registerEventHandler(
//     Bitrix\Iblock\Elements\ElementLangReviewTable::class,
//     DataManager::EVENT_ON_BEFORE_ADD,
//     'lang.academy',
//     Lang\Academy\ReviewRating::class,
//     'onAfterAddReview'
// );

// EventManager::getInstance()->unRegisterEventHandler(
//     Bitrix\Iblock\Elements\ElementLangReviewTable::class,
//     DataManager::EVENT_ON_BEFORE_ADD,
//     'lang.academy',
//     Lang\Academy\ReviewRating::class,
//     'onAfterAddReview'
// );


// $reviewTable = Data::getTableString('LangReview')
//     ::createObject()
//     ->setName('Тест')
//     ->set('ur', 1)
//     ->set('score', 1)
//     ->set('uo', 1);


    // "LangOrderOffer";
	// private const string LANG_SERVICE_ORDER = "LangServiceOrder";

$cutoff = DateTime::createFromPhp(
    (new \DateTime())->sub(new \DateInterval("PT12H"))
);

// Data::getTableString("LangOrderOffer")::query()
//     ->setSelect([
//         'ID', 'ofr.VALUE', 'ORDER.order.VALUE'
//     ])
//     ->where('sel.VALUE', 'Y')
//     ->where('TIMESTAMP_X', '<=', $cutoff)
//     ->registerRuntimeField((new Reference('ORDER', Data::getTableString("LangServiceOrder"), Join::on('this.ofr.VALUE', 'ref.ID')))
//         ->configureJoinType('inner'))
//     ->fetchCollection()
//     ->walk(static function ($offer): void {
//         echo 'offerId - ', $offer->getId(), '<br>';
//         echo 'serviceId - ', $offer->getOfr()->getValue(), '<br>';
//         echo 'orderId - ', $offer->get('ORDER')->getOrder()->getValue(), '<br>';
//     });

// `~


// c-i^a tdl-n_a bc-t_a h:tdl-n_a mt-0_p b:bsg-b_*
?>
<?
// echo floatval("1");
// include_once 'CssNumericValue.php';
// // include_once 'CssNumericValueParser.php';
// include_once 'CssNumericValueParserTests.php';
// include_once 'CssNumeric.php';
// // include_once 'CssValueParser.php';
// include_once 'CssValueParserTest.php';
// include_once 'CssValueParser_1.php';
// // include_once 'csspars.php';
// include_once 'css.php';
// include_once 'css2.php';
// include_once 'CssValue.php';
// include_once 'y.php';
// include_once 'ParserYC.php';


$testCss = [
    // --- базовые значения: числа и единицы измерения ---
    'd(10px,v(--x' => 'drop-shadow(10px), var(--x)',
    'd(10px,--x,red' => 'drop-shadow(10px, var(--x), red)',
    '100' => '100%',
    '0' => 0,
    '1' => 1,
    '12px' => '12px',
    '2.5' => '2.5',
    '.5vh' => '.5vh',
    '-.5px' => '-.5px',
    '50%' => '50%',
    '1turn' => '1turn',
    '250ms' => '250ms',
    '1rem' => '1rem',
    '100vmin' => '100vmin',
    '1in' => '1in',
    '0.5fr' => '0.5fr',
    '1q' => '1q',
    '1px' => '1px',
    '5' => '5',

    // --- операторы внутри calc ---
    '1/3'       => '1 / 3',
    // Неправильно
    'c(100vw-2' => 'calc(100vw - 2)',
    // Правильно
    'c(100vw-2px' => 'calc(100vw - 2px)',
    // Неправильно
    'c(2*3+4'   => 'calc(2 * 3 + 4)',
    // Правильно
    'c(2px*3px+4px'   => 'calc(2px * 3px + 4px)',
    'c(100%/3'  => 'calc(100% / 3)',
    'c(-2px+5px'=> 'calc(-2px + 5px)',
    'c(1px*2+3' => 'calc(1px * 2 + 3)',
    'c(-v(--x)' => 'calc(-var(--x))',
    // ===
    'c(v(--w)*2'=> 'calc(var(--w) * 2)',
    '-c(v(--w)*2'=> '-calc(var(--w) * 2)',

    // --- разделители: _ (пробел) и / (слэш) ---
    'col-start_6/span_4'  => '',
    'span_8'              => 'span 8',
    '1_2_3'               => '1 2 3',
    'rt(4,1fr/rt(3,500px' => 'repeat(4, 1fr) / repeat(3, 500px)',

    // --- math-функции ---
    'cp(16px,2.67px+1.11vw,24px' => 'clamp(16px, 2.67px + 1.11vw, 24px)',
    'cp(1rem,c(100vw-2),3rem'    => 'clamp(1rem, calc(100vw - 2), 3rem)',
    'mn(1px,2px'                 => 'min(1px, 2px)',
    'mx(1px,2px'                 => 'max(1px, 2px)',
    'm(18,5'                     => 'mod(18, 5)',
    'rm(18,5'                    => 'rem(18, 5)',
    'pw(2,8'                     => 'pow(2, 8)',
    'h(1,2,3'                    => 'hypot(1, 2, 3)',
    'a2(1,2'                     => 'atan2(1, 2)',
    'a(-5px'                     => 'abs(-5px)',
    'sg(-1'                      => 'sign(-1)',
    'sq(2'                       => 'sqrt(2)',
    'ex(2'                       => 'exp(2)',
    'l(2,10'                     => 'log(2, 10)',
    'sn(45deg'                   => 'sin(45deg)',
    'cs(0.5rad'                  => 'cos(0.5rad)',
    'tn(1turn'                   => 'tan(1turn)',
    'rn(24px,1px'                => 'round(24px, 1px)',
    'ft(300px'                   => 'fit-content(300px)',
    'rt(2,nx(100px,1fr))'        => 'repeat(2, minmax(100px, 1fr))',
    'rt(auto-fit,nx(200px,1fr'   => '',

    // --- переменные ---
    'v(--w'                 => 'var(--w)',
    'v(--w,16px'            => 'var(--w, 16px)',
    'v(--w,v(--margin,16px' => 'var(--w, var(--margin, 16px))',
    'v(--a,v(--b,v(--c,0))' => 'var(--a, var(--b, var(--c, 0)))',
    'e(--spacing'           => 'env(--spacing)',
    'v(--w,c(1px+1px'       => 'var(--w, calc(1px + 1px))',

    // --- filter-функции (цепочки через запятую) ---
    'b(5px'                => 'blur(5px)',
    'bs(1.5'               => 'brightness(1.5)',
    'ct(200%'              => 'contrast(200%)',
    'g(50%'                => 'grayscale(50%)',
    'i(0.5'                => 'invert(0.5)',
    'o(0.5'                => 'opacity(0.5)',
    'sa(0.3'               => 'sepia(0.3)',
    'se(2'                 => 'saturate(2)',
    'hr(45deg'             => 'hue-rotate(45deg)',
    'd(10px,5px,red'       => 'drop-shadow(10px, 5px, red)',
    'd(10px,5px,red)'      => 'drop-shadow(10px, 5px, red)',
    'd(10px,5px,fff)'      => 'drop-shadow(10px, 5px, fff)',
    'd(10px,5px,-2px'      => 'drop-shadow(10px, 5px, -2px)',
    'b(5px_bs(1.5_ct(200%' => 'blur(5px) brightness(1.5) contrast(200%)',
    'b(5px,bs(1.5,ct(200%)'=> 'blur(5px) brightness(1.5) contrast(200%)',
    'b(5px_bs(1.5_ct(200%)'=> 'blur(5px) brightness(1.5) contrast(200%)',
    'b(5px)_bs(1.5'         => 'blur(5px) brightness(1.5)',

    // --- transform-функции (цепочки через _ -> пробел) ---
    't(10px,20px'        => 'translate(10px, 20px)',
    'tx(10px'            => 'translateX(10px)',
    'ty(20px'            => 'translateY(20px)',
    'tz(50px'            => 'translateZ(50px)',
    'td(10px,20px,30px'  => 'translate3d(10px, 20px, 30px)',
    'r(45deg'            => 'rotate(45deg)',
    'rx(30deg'           => 'rotateX(30deg)',
    'ry(45deg'           => 'rotateY(45deg)',
    'rz(90deg'           => 'rotateZ(90deg)',
    'rd(1,0,0,45deg'     => 'rotate3d(1, 0, 0, 45deg)',
    's(1.2,0.8'          => 'scale(1.2, 0.8)',
    'sx(1.2'             => 'scaleX(1.2)',
    'sy(0.8'             => 'scaleY(0.8)',
    'sz(2'               => 'scaleZ(2)',
    'sd(1,1,10'          => 'scale3d(1, 1, 10)',
    'sk(5deg,10deg'      => 'skew(5deg, 10deg)',
    'skx(15deg'          => 'skewX(15deg)',
    'sky(10deg'          => 'skewY(10deg)',
    'p(500px'            => 'perspective(500px)',
    'mr(1,2,3,4,5,6'     => 'matrix(1, 2, 3, 4, 5, 6)',
    'm3(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16' => 'matrix3d(1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16)',
    'rx(30deg_ry(45deg'  => 'rotateX(30deg) rotateY(45deg)',
    'tx(10px)ty(20px'    => 'translateX(10px) translateY(20px)',
    't(10px,20px_r(45deg'=> 'translate(10px, 20px) rotate(45deg)',

    // --- невалидные: parse() обязан вернуть null ---
    '2x'        => '',
    '12abc'     => '',
    '1px 2px'   => '',
    '1px2px'    => '',
    '2.5.3'     => '',
    '%5px'      => '',
    'v(--1x,5px'=> '',
    'rt(4,1fr))'=> '',
    'rt(4,'     => '',
    'rt(,4)'    => '',
    'rt(12,1fr,'=> '',
    'c(2,)'     => '',
    'bs('       => '',
    'foo(2px'   => '',
    'q(1px'     => '',
    ')1px'      => '',

    // --- grid: repeat() и minmax() ---
    'rt(3,1fr'                    => 'repeat(3, 1fr)',
    'rt(3,1fr)'                   => 'repeat(3, 1fr)',
    'rt(auto-fill,nx(250px,1fr'   => 'repeat(auto-fill, minmax(250px, 1fr))',
    'rt(auto-fit,nx(250px,1fr))'  => 'repeat(auto-fit, minmax(250px, 1fr))',
    'rt(auto-fit,nx(min-content,1fr' => 'repeat(auto-fit, minmax(min-content, 1fr))',
    'rt(2,nx(0,1fr'               => 'repeat(2, minmax(0, 1fr))',
    'rt(4,1fr_2fr'                => 'repeat(4, 1fr) 2fr',
    'rt(2,ft(50%'                 => 'repeat(2, fit-content(50%))',
    'rt(auto-fit,cp(240px,50vw,1fr' => 'repeat(auto-fit, clamp(240px, 50vw, 1fr))',
    'rt(v(--n,3),1fr'             => 'repeat(var(--n, 3), 1fr)',

    // --- grid: трек-листы через _ (пробел) ---
    '1fr_nx(200px,1fr_auto'       => '1fr minmax(200px, 1fr) auto',
    'nx(100px,1fr_nx(100px,1fr'   => 'minmax(100px, 1fr) minmax(100px, 1fr)',
    'ft(200px_1fr'                => 'fit-content(200px) 1fr',
    'mn(100%,300px)_1fr'          => 'min(100%, 300px) 1fr',
    'auto_auto_auto'              => 'auto auto auto',
    'max-content_auto_min-content'=> 'max-content auto min-content',
    'min-content'                 => 'min-content',
    'auto'                        => 'auto',

    // --- grid: math-функции внутри треков ---
    'nx(c(50%-10px),1fr'          => 'minmax(calc(50% - 10px), 1fr)',
    'v(--col,nx(120px,1fr'        => 'var(--col, minmax(120px, 1fr))',
    'c(100vw-32px)_1fr'           => 'calc(100vw - 32px) 1fr',
    'c(2*10px)_1fr'               => 'calc(2 * 10px) 1fr',
    'c(1rem+2px)_1fr'             => 'calc(1rem + 2px) 1fr',
    '1fr/2fr/3fr'                 => '1fr / 2fr / 3fr',

    // --- grid: grid-column / grid-row / grid-area ---
    'span_2'                      => 'span 2',
    '-1/2'                        => '-1 / 2',
    '1/-1'                        => '1 / -1',
    '2/span_3'                    => '2 / span 3',
    'col-start_2/span_2'          => 'col-start 2 / span 2',
    'col-end_-2'                  => 'col-end -2',
    'main-start/main-end'         => 'main-start / main-end',
    'footer/header'               => 'footer / header',
    '1/2/3/4'                     => '1 / 2 / 3 / 4',
    'auto/span_2/auto/span_3'     => 'auto / span 2 / auto / span 3',

    // --- grid: gap, auto-flow ---
    '24px_12px'                   => '24px 12px',
    'row_dense'                   => 'row dense',
    'r_d' => 'row dense',
    'space-between'               => 'space-between',

    // --- grid: невалидные ---
    'rt(,1fr'                     => '',
    'nx(1fr,)'                    => '',
    '1fr_'                        => '',
    '_1fr'                        => '',
    'rt(3,'                       => '',
    'span_'                       => '',
    'rt(3,1fr_'                   => '',
    'nx(100px,'                   => '',

    // --- grid-auto-columns / grid-auto-rows ---
    'nx(min-content,max-content'  => 'minmax(min-content, max-content)',
    'c(50px+1rem'                 => 'calc(50px + 1rem)',
    '150px'                       => '150px',

    // --- gap / row-gap / column-gap ---
    '1rem_2rem'                   => '1rem 2rem',
    '2%'                          => '2%',
    'v(--gap,10px'                => 'var(--gap, 10px)',
    'c(8px+2px'                   => 'calc(8px + 2px)',

    // --- grid-template-rows (дополнительно) ---
    'rt(3,20px'                   => 'repeat(3, 20px)',
    '100px_rt(auto,1fr'           => '100px repeat(auto, 1fr)',
    'rt(2,1fr)_rt(2,1fr'          => 'repeat(2, 1fr) repeat(2, 1fr)',

    // --- grid-template (шорткат) ---
    'rt(2,1fr)/rt(3,1fr'          => 'repeat(2, 1fr) / repeat(3, 1fr)',
    'auto_1fr/100px_auto'         => 'auto 1fr / 100px auto',

    // --- grid-template-areas (без кавычек) ---
    'header_header'               => 'header header',
    'nav_main_aside'              => 'nav main aside',
    'logo_nav_nav_nav'            => 'logo nav nav nav',
    'footer_footer_footer'        => 'footer footer footer',

    // --- grid-column / grid-row (дополнительно) ---
    '-1/span_2'                   => '-1 / span 2',
    'v(--a)/v(--b'                => 'var(--a) / var(--b)',
    'c(2+1)/span_2'               => 'calc(2 + 1) / span 2',
    'span_v(--n'                  => 'span var(--n)',
    'auto/2'                      => 'auto / 2',

    // --- grid-area ---
    'header/main/aside/footer'    => 'header / main / aside / footer',
    'hd/span_2/main/span_3'       => 'hd / span 2 / main / span 3',
    'v(--r)/auto'                 => 'var(--r) / auto',

    // --- grid-auto-flow ---
    'row'                         => 'row',
    'column'                      => 'column',
    'dense'                       => 'dense',
    'column_dense'                => 'column dense',

    // --- align-items / justify-items / align-content / justify-content / place-* ---
    'center' => '',
    'start' => '',
    'end' => '',
    'stretch' => '',
    'baseline' => '',
    'center_start' => '',
    'first_baseline' => '',
    'last_baseline' => '',
    'safe_center' => '',
    'space-around' => '',
    'space-evenly' => '',
    'center_safe_end' => '',
    'stretch_start' => '',
    'center_stretch' => '',
    'center_end' => '',
    'start_space-between' => '',

    // --- order ---
    '2'                           => '2',
    '-1'                          => '-1',
    'v(--z'                       => 'var(--z)',

    // --- значения по умолчанию: префикс -> полное значение ---
    'rt(aft,nx(mnc,mxc' => 'repeat(auto-fit, minmax(min-content, max-content))',
    'rt(afl,1fr' => 'repeat(auto-fill, 1fr)',
    'rt(a,1fr' => 'repeat(auto, 1fr)',
    'nx(a,1fr' => 'minmax(auto, 1fr)',
    'nx(mnc,1fr' => 'minmax(min-content, 1fr)',
    'nx(mxc,1fr' => 'minmax(max-content, 1fr)',
    'nx(ftc,1fr' => 'minmax(fit-content, 1fr)',
    'nx(a,mnc' => 'minmax(auto, min-content)',
    'p(n' => 'perspective(none)',
    'v(--x,nx(a,1fr' => 'var(--x, minmax(auto, 1fr))',
    'nx(aft,1fr' => 'minmax(auto-fit, 1fr)',
    // 'nx(aft,1fr' => 'minmax(aft, 1fr)',
    'aft' => '',
    'n' => '',
    'g5' => '',
    'g-1' => '',

    // --- невалидные grid-кейсы ---
    'rt(3,1fr,,'                  => '-',
    'nx(100px,1fr))'              => '-',
    '_auto'                       => '-',
    '/2'                          => '-',
    'dense_'                      => '-',
    'nx(min-content,'             => '-',
    'header_'                     => '-',
    'center_'                     => '-',
    'v(--r)/'                     => '-',
    'rt(2,_1fr'                   => '-',
    'span_2_'                     => '-',
    '_1'                          => '-',
    'c(2+_1'                      => '-',
    '1fr_2fr_'                    => '-',
    // 
    'all_3s' => 'all 3s',
];


// echo '<div class="d-f mr--8 ml--8 f-12">';
    // echo '<div class="xl:w-a pix-16">';
    //     $start = microtime( true );
    //     echo '<h2>Grok</h2>';
    //     foreach($testCss as $mod => $natur) {
    //         // $valid = CssNumericValue::isValid($mod) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
    //         // $v = CssNumericValue::parse($mod);
    //         // echo "Значение модификатора: ", $mod, " Эталон: ", $natur, " Выход: <b>",  $v, '</b><br>'; // clamp(16px, 2.67px + 1.11vw, 24px)

    //         $css = new CssValueParser();
    //         $v = $css->parse($mod);

    //         $valid = ($v == $natur) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
    //         $border = ($v == $natur) ? 'style="border: 2px solid green;"' : 'style="border: 2px solid red;"';

    //         // var_dump($v);

    //         echo "<pre {$border}>";
    //         // echo "\nТест #{$f['num']}\n";
    //         echo "  Вход:       {$mod}\n";
    //         echo "  Ожидалось:  {$natur}\n";
    //         echo "  Получено:   {$v}\n";
    //         echo "  Правильно:  {$valid}\n";
    //         echo '</pre>';
    //     }
    //     $diff = sprintf( '%.6f sec.', microtime( true ) - $start );
    //     echo "<p>{$diff}</p>";
    // echo '</div>';

    // echo '<div class="xl:w-a pix-16">';
    //     $start = microtime( true );
    //     echo '<h2>Grok 2</h2>';
    //     foreach($testCss as $mod => $natur) {
    //         // $valid = CssNumericValue::isValid($mod) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
    //         // $v = CssNumericValue::parse($mod);
    //         // echo "Значение модификатора: ", $mod, " Эталон: ", $natur, " Выход: <b>",  $v, '</b><br>'; // clamp(16px, 2.67px + 1.11vw, 24px)

    //         $param = null;
    //         if($mod == 'r_d') {
    //             $param = [
    //                 "value" => [
    //                     ["default" => "inherit", "prefix" => "i"],
    //                     ["default" => "row", "prefix" => "r"],
    //                     ["default" => "column", "prefix" => "c"],
    //                     ["default" => "dense", "prefix" => "d"]
    //                 ]
    //             ];
    //         }
    //         $cs = new CssValue();
    //         $v = $cs->parse($mod, $param);
    //         $valid = ($v == $natur) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
    //         $border = ($v == $natur) ? 'style="border: 2px solid green;"' : 'style="border: 2px solid red;"';

    //         echo "<pre {$border}>";
    //         // echo "\nТест #{$f['num']}\n";
    //         echo "  Вход:       {$mod}\n";
    //         echo "  Ожидалось:  {$natur}\n";
    //         echo "  Получено:   {$v}\n";
    //         echo "  Правильно:  {$valid}\n";
    //         echo '</pre>';
    //     }
    //     $diff = sprintf( '%.6f sec.', microtime( true ) - $start );
    //     echo "<p>Grok - {$diff}</p>";
    // echo '</div>';

    // echo '<div class="xl:w-a pix-16">';
    //     $start = microtime( true );
    //     echo '<h2>Яндекс</h2>';
    //     foreach($testCss as $mod => $natur) {
    //         // $valid = CssNumericValue::isValid($mod) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
    //         // $v = CssNumericValue::parse($mod);
    //         // echo "Значение модификатора: ", $mod, " Эталон: ", $natur, " Выход: <b>",  $v, '</b><br>'; // clamp(16px, 2.67px + 1.11vw, 24px)

    //         $param = null;
    //         if($mod == '100') {
    //             $param = [
    //                 "unit" => "%"
    //             ];
    //         }

    //         if($mod == 'r_d') {
    //             $param = [
    //                 "value" => [
    //                     ["default" => "inherit", "prefix" => "i"],
    //                     ["default" => "row", "prefix" => "r"],
    //                     ["default" => "column", "prefix" => "c"],
    //                     ["default" => "dense", "prefix" => "d"]
    //                 ]
    //             ];
    //         }

    //         $css = new ParserY();
    //         $v = $css->parse($mod, $param);
    //         $valid = ($v == $natur) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
    //         $border = ($v == $natur) ? 'style="border: 2px solid green;"' : 'style="border: 2px solid red;"';

    //         echo "<pre {$border}>";
    //         // echo "\nТест #{$f['num']}\n";
    //         echo "  Вход:       {$mod}\n";
    //         echo "  Ожидалось:  {$natur}\n";
    //         echo "  Получено:   {$v}\n";
    //         echo "  Правильно:  {$valid}\n";
    //         echo '</pre>';
    //     }
    //     $yan = sprintf( '%.6f sec.', microtime( true ) - $start );
    //     echo "<p>Яндекс - {$yan}</p>";
    // echo '</div>';

    // echo '<div class="xl:w-a pix-16">';
    //     $start = microtime( true );
    //     echo '<h2>Общий</h2>';
    //     foreach($testCss as $mod => $natur) {
    //         // $valid = CssNumericValue::isValid($mod) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
    //         // $v = CssNumericValue::parse($mod);
    //         // echo "Значение модификатора: ", $mod, " Эталон: ", $natur, " Выход: <b>",  $v, '</b><br>'; // clamp(16px, 2.67px + 1.11vw, 24px)

    //         $param = null;
    //         if($mod == '100') {
    //             $param = [
    //                 "unit" => "%"
    //             ];
    //         }

    //         if($mod == 'r_d') {
    //             $param = [
    //                 "value" => [
    //                     ["default" => "inherit", "prefix" => "i"],
    //                     ["default" => "row", "prefix" => "r"],
    //                     ["default" => "column", "prefix" => "c"],
    //                     ["default" => "dense", "prefix" => "d"]
    //                 ]
    //             ];
    //         } elseif($mod == 'all_3s') {
    //             $param = [
    //                 "type" => "mixed",
    //                 "value" => [
    //                     ["default" => "inherit", "prefix" => "i"],
    //                     ["default" => "auto", "prefix" => "a"]
    //                 ]
    //             ];
    //         }

    //         $css = new CssYC();
    //         $v = $css->parse($mod, $param);
    //         $valid = ($v == $natur) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
    //         $border = ($v == $natur) ? 'style="border: 2px solid green;"' : 'style="border: 2px solid red;"';

    //         echo "<pre {$border}>";
    //         // echo "\nТест #{$f['num']}\n";
    //         echo "  Вход:       {$mod}\n";
    //         echo "  Ожидалось:  {$natur}\n";
    //         echo "  Получено:   {$v}\n";
    //         echo "  Правильно:  {$valid}\n";
    //         echo '</pre>';
    //     }
    //     $old = sprintf( '%.6f sec.', microtime( true ) - $start );
    //     $yc = $old / $yan;
    //     echo "<p>Общий Яндекс - Claude - {$old} - {$yc}</p>";
    // echo '</div>';

    /*echo '<div class="xl:w-a pix-16">';
        $start = microtime( true );
        echo '<h2>Claude</h2>';
        foreach($testCss as $mod => $natur) {
            // $valid = CssNumericValue::isValid($mod) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
            // $v = CssNumericValue::parse($mod);
            // echo "Значение модификатора: ", $mod, " Эталон: ", $natur, " Выход: <b>",  $v, '</b><br>'; // clamp(16px, 2.67px + 1.11vw, 24px)
            $param = null;
            if($mod == 'r_d') {
                $param = [
                    "value" => [
                        ["default" => "inherit", "prefix" => "i"],
                        ["default" => "row", "prefix" => "r"],
                        ["default" => "column", "prefix" => "c"],
                        ["default" => "dense", "prefix" => "d"]
                    ]
                ];
            }
            $cs = new Css2();
            $v = $cs->parse($mod, $param);
            $valid = ($v == $natur) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
            $border = ($v == $natur) ? 'style="border: 2px solid green;"' : 'style="border: 2px solid red;"';

            echo "<pre {$border}>";
            // echo "\nТест #{$f['num']}\n";
            echo "  Вход:       {$mod}\n";
            echo "  Ожидалось:  {$natur}\n";
            echo "  Получено:   {$v}\n";
            echo "  Правильно:  {$valid}\n";
            echo '</pre>';
        }
        $diff = sprintf( '%.6f sec.', microtime( true ) - $start );
        echo "<p>Claude - {$diff}</p>";
    echo '</div>';*/

    // echo '<div class="xl:w-a pix-16">';
    //     echo '<h2>Яндекс 2</h2>';
    //     foreach($testCss as $mod => $natur) {
    //         // $valid = CssNumericValue::isValid($mod) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
    //         // $v = CssNumericValue::parse($mod);
    //         // echo "Значение модификатора: ", $mod, " Эталон: ", $natur, " Выход: <b>",  $v, '</b><br>'; // clamp(16px, 2.67px + 1.11vw, 24px)

    //         $css = new CssParser();
    //         $v = $css->parse($mod, null);
    //         $valid = ($v == $natur) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
    //         $border = ($v == $natur) ? 'style="border: 2px solid green;"' : 'style="border: 2px solid red;"';

    //         echo "<pre {$border}>";
    //         // echo "\nТест #{$f['num']}\n";
    //         echo "  Вход:       {$mod}\n";
    //         echo "  Ожидалось:  {$natur}\n";
    //         echo "  Получено:   {$v}\n";
    //         echo "  Правильно:  {$valid}\n";
    //         echo '</pre>';
    //     }
    // echo '</div>';

    /*echo '<div class="xl:w-a pix-16">';
        echo '<h2>Giga</h2>';
        foreach($testCss as $mod => $natur) {
            // $valid = CssNumericValue::isValid($mod) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
            // $v = CssNumericValue::parse($mod);
            // echo "Значение модификатора: ", $mod, " Эталон: ", $natur, " Выход: <b>",  $v, '</b><br>'; // clamp(16px, 2.67px + 1.11vw, 24px)

            $parser = new CssValueParser();
            $v = $parser->parse($mod);
            // $v = $css->parse($mod);
            $valid = ($v == $natur) ? '<b style="color:green">Да</b>' : '<b style="color:red">Нет</b>';
            $border = ($v == $natur) ? 'style="border: 2px solid green;"' : 'style="border: 2px solid red;"';

            echo "<pre {$border}>";
            // echo "\nТест #{$f['num']}\n";
            echo "  Вход:       {$mod}\n";
            echo "  Ожидалось:  {$natur}\n";
            echo "  Получено:   {$v}\n";
            echo "  Правильно:  {$valid}\n";
            echo '</pre>';
        }
    echo '</div>';*/

// echo '</div>';



// echo '<pre>', print_r($v, 1), '</pre>';

// var_dump(CssNumericValue::isValid('v(--w)'));



// $payAccount = Data::getTableString("LangBalansOutAccount")::query()
//     ->setSelect(['IBLOCK_ID', 'lName.VALUE', 'nName.VALUE', 'spb_' => 'spb.VALUE'])
//     ->where('ACTIVE', 'Y')
//     ->where('usr.VALUE', 1)
//     ->where('pays.VALUE', 872)
//     ->where('ID', 893)
//     ->fetch();

// echo '<pre>', print_r($payAccount, 1), '</pre>';

// $save = $reviewTable->save();

// if($save->isSuccess()) {
//     echo $reviewTable->getId(), '<br>';
// } else {
//     echo '<pre>', print_r($save->getErrorMessages(), 1), '</pre>';
// }

// $iblock = \Bitrix\Iblock\Iblock::wakeUp("6");

// echo $iblock->getEntityDataClass(), '<br>--';

// Bitrix\Iblock\Elements\ElementLangReviewTable


// echo Bitrix\Iblock\Element::OnBeforeAdd;

// use Bitrix\Main\ORM\Data\DataManager;
// use Bitrix\Main\EventManager;

// $eventManager = EventManager::getInstance();

// // Проверяем, есть ли обработчик для события OnAfterUserRegister в модуле main
// if ($eventManager->hasEventHandler(\Bitrix\Iblock\Elements\ElementLangReviewTable::class, DataManager::EVENT_ON_AFTER_ADD)) {
//     echo "Обработчик зарегистрирован.\n";
// } else {
//     echo "Обработчик не найден.\n";
// }

// use Bitrix\Main\Engine\CurrentUser;
// CurrentUser::get()->getId();

// if(intval(CurrentUser::get()->getId()) > 0) {
//     \CPullWatch::Add(CurrentUser::get()->getId(), 'LangOrderOfferUpdate');
// }

// echo '<pre>', print_r(\CPullWatch::getUsersByTag("LangOrderOfferUpdate"), 1), '</pre>';

// Order::reSelectAnswer(922);

// echo '<pre>', print_r(\Bitrix\Im\Counter::get(), 1), '</pre>';


use Bitrix\UI\EntitySelector\Configuration;


// $extensions = Configuration::getExtensions();

// foreach (\Bitrix\Main\ModuleManager::getInstalledModules() as $moduleId => $moduleDesc)
// {
//     $settings = \Bitrix\Main\Config\Configuration::getInstance($moduleId)->get('ui.entity-selector');
//     echo $moduleId . '<br>';
//     echo '<pre>', print_r($settings, 1), '</pre>';
//     // if (empty($settings) || !is_array($settings))
//     // {
//     //     continue;
//     // }
// }

// $settings = \Bitrix\Main\Config\Configuration::getInstance("im")->get('ui.entity-selector');

// echo '<pre>', print_r($settings, 1), '</pre>';

// \CIMSettings::SetSetting(\CIMSettings::SETTINGS, [
//         'sendByEnter' => 'Y',
//         'privacyMessage' => 'all',
//         'privacyCall' => 'all',
//         'privacyChat' => 'all',
//         'privacySearch' => 'all',
//         'enableDarkTheme' => 'light',
//         'notifyScheme' => 'expert',
//         'notifyAutoRead' => false,
//         'viewBirthday' => false,
//         'notifySchemeSendSite' => true,
//         'notifySchemeSendEmail' => true
//     ], 10);

$toUser = 1;
$fromUser = 7;
$orderId = 110;
$serviceId = 810;
$orderCode = '110-privatnyy-zakaz-003006';

// Удалить заказ и связанные элементы заказы чаты
// Data::getTableString("LangServiceOrder")::query()
//     ->setSelect(["ID", 'order.VALUE', 'chat.VALUE'])->fetchCollection()
//     ->walk(static function($service, $key) use (&$processedKeys) {

//         if(!empty($service?->getOrder()?->getValue())) {
//             Order::delete($service->getOrder()->getValue());
//         }

//         if(!empty($service?->getChat()?->getValue())) {
//             CIMChat::deleteChat(['ID' => $service->getChat()->getValue()]);
//         }

//         Data::getTableString("LangOrderOffer")::query()
//             ->setSelect(['ID'])
//             ->where('ofr.VALUE', $service->getId())
//             ->fetchCollection()
//             ->walk(static function($offer, $k) use (&$processedK) {
//                 $offer->delete();
//             });

//         $service->delete();
        
//     });



$keyboard = new Keyboard(111);

$command = 'notifyConfirm';
$keyboard->addButton(
    [
        'TEXT' => 'Открыть заказ',
        // 'COMMAND' => $command,
        // 'COMMAND_PARAMS' => $notifyItem['ID'].'|'.$button['VALUE'],
        'LINK' => "/order/{$orderCode}/",
        'TEXT_COLOR' => '#fff',
        'BG_COLOR' => '#8BC84B', // $button['TYPE'] === 'accept' ? '#8BC84B' : '#ef4b57',
        'DISPLAY' => 'LINE'
    ]
);
$keyboard->addButton(
    [
        'TEXT' => 'Отказаться',
        'COMMAND' => $command,
        'COMMAND_PARAMS' => "614|Y",
        // 'LINK' => "/order/{$orderCode}/",
        'TEXT_COLOR' => '#fff',
        'BG_COLOR' => '#ef4b57', // $button['TYPE'] === 'accept' ? '#8BC84B' : '#ef4b57',
        'DISPLAY' => 'LINE',
        "BLOCK" => "Y",
        "OFF_BG_COLOR" => "#8c94a8",
        "OFF_TEXT_COLOR" => "#000",
    ]
);

$message = [
    "TO_USER_ID" => $toUser, // Кому
    "FROM_USER_ID" => $fromUser, // Кто
    "MESSAGE_TYPE" => IM_MESSAGE_SYSTEM,
    "NOTIFY_TYPE" => IM_NOTIFY_SYSTEM,
    "NOTIFY_MODULE" => "im",
    "NOTIFY_TAG" => "order|private|{$orderId}|{$fromUser}|{$toUser}|0|{$serviceId}|".rand(),
    "NOTIFY_MESSAGE" => "Вам поступил личный заказ [url=/order/{$orderCode}/]№{$orderId}[/url]",
    "NOTIFY_MESSAGE_OUT" => "",
    "NOTIFY_LINK" => "/order/{$orderCode}/",
    // "NOTIFY_BUTTONS" => [
    //     [
    //         'TITLE' => 'Просмотр',
    //         'VALUE' => 'link',
    //         'TYPE' => 'accept',
    //         'URL' => "https://work.acm.tw1.su/order/{$orderCode}/?CONFIRM=Y",
    //         'LINK' => "https://work.acm.tw1.su/order/{$orderCode}/?CONFIRM=Y"
    //     ],
    //     ['TITLE' => 'Отказаться', 'VALUE' => 'N', 'TYPE' => 'cancel']
    // ],
    "KEYBOARD" => $keyboard
];

// \CIMNotify::Add($message);
// \CIMMessage::Add(array(  
//     'FROM_USER_ID' => $fromUser,  
//     'TO_USER_ID' => $toUser, 
//     'MESSAGE' => 'Пишу в чат тебе', 
//     'PUSH' => 'Y',
//     "KEYBOARD" => $keyboard,
// ));
?>

<section class="w-100">
    <div class="<?=comp::get("container-full")?>" id="application">
        <input type="text" value="" name="text" class="form-order--text">
    </div>
    <div class="<?=comp::get("container-full")?>">
        <div id="mess1"></div>
    </div>
</section>

<style>
    .bx-im-next-layout-dialog-messages > div {
        position: relative;
    }
</style>

<script>
    // BX.Runtime.loadExtension('ui.avatar-editor').then((exports) => {
    //     console.info(exports)
    // })
    // BX.Vue3.BitrixVue.createApp({
    //     // опции компонента
    //     template: `<bx-im-component-dialog
	// 					:userId="1"
	// 					:dialogId="chat41"
	// 					:showMessageUserName="false"
	// 					:showMessageAvatar="false"
	// 				 />`
    // }).mount('#application');

    // BX.Runtime.loadExtension('im.application.notifications').then((exports) => {
    //     console.log(exports);
    //     // window.BXIM = window.BXIM || BX.IM;
    //     // var messenger = exports.Launch('messenger', {node: '#mess1'})
    //     //     .then(application => console.log('Application Sidebar v2 launched', application));

    //     // messenger

    //     // BX.ready(function() {
    //     //     var messenger = exports.Launch('notifications', {node: '#mess1'})
    //     //         .then(application => console.log('Application Sidebar v2 launched', application));
    //     // })

    //     // BX.ready(function() {
	// 	// 	BXIM = new BX.IM(BX('mess1'), {
    //     //         init: true
    //     //     })
    //     // })
    // });

    // BX.Runtime.loadExtension('ui.text-editor').then((exports) => {
    //     // console.log(exports);
    //     var edit = exports.TextEditor;
    //     // console.info(new exports.TextEditor())

    //     var editor = new exports.TextEditor(
    //         {
    //             editable: true,
    //             contentType: 'html',
    //             content: "[p]Тест[/p]",
    //             newLineMode: 'paragraph',
    //             events:  {
    //                 onUpdate: (editor) => {
    //                     console.info('update')
    //                 },
    //                 onChange: (event) => {

    //                     document.querySelector('.form-order--text').value = event.target.getText()
    //                     // console.info(event.target.getRootContainer().getChildren())
    //                     // BX.UI.Lexical.Html
    //                     // console.info(event.target.getLexicalEditor())

    //                     console.info(event.target.getText().replaceAll('[', '<').replaceAll(']', '>'))
    //                     event.target.getLexicalEditor().getEditorState().read(() => {
                            
    //                         // console.info(event.target.getLexicalEditor().$getSelection())
    //                         // console.info(BX.UI.Lexical.Core.$getSelection())
    //                         // console.info(BX.UI.Lexical.Html.$generateHtmlFromNodes(event.target.getLexicalEditor(), BX.UI.Lexical.Core.$getSelection()))
    //                     })
    //                 }
    //             },
    //             toolbar: [
    //                 // "heading",
    //                 // "paragraph",
    //                 "bold",
    //                 "italic",
    //                 "underline",
    //                 // "strike",
    //                 // "foreColor",
    //                 "code",
    //                 "link",
    //                 "numbered-list",
    //                 "bulleted-list",
    //                 // "RemoveFormat",
    //                 // "InsertOrderedList",
    //                 // "InsertUnorderedList",
    //                 // "SmileList",
    //                 // "Source",
    //                 // "separator",
	// 	            "quote",
    //                 // "spoiler",
    //                 "table",
    //                 // "image"
    //                 // "file",
    //             ],
    //             floatingToolbar: [
    //                 "bold",
    //                 "italic",
    //                 "underline",
    //                 "code",
    //                 "link",
    //                 "numbered-list",
    //                 "bulleted-list",
	// 	            "quote",
    //                 // "spoiler",
    //                 "table",
    //             ],
    //             hideToolbar: true,
    //             minHeight: 500,
    //             placeholder: 'Описание',
    //             plugins: edit.getBuiltinPlugins()
    //         }
    //     )

    //     const app = document.getElementById('application');
    //     // editor.renderTo(app)
    //     // app.append(editor.renderTo());
    //     // console.info(editor.getText())
    //     // console.info(editor.getOptions())
        

    //     editor.getLexicalEditor().getEditorState().read(() => {

    //         // console.info()
	// 		// const bbCodeAst = $exportToBBCode($getRoot(), this);

	// 		// console.log("bbCodeAst", bbCodeAst);

    //         // console.info(editor.getBBCodeScheme().encoder)

	// 		// return bbCodeAst.toString();
	// 	});
    // });

    // BX.Runtime.loadExtension('langmess.messenger').then((exports) => {
    //     // console.info(exports);

    //     var chat = new exports.MessengerApplication({node: "#mess", dialogId: "chat41"});
    //     // chat.setInitialApplicationInfo()

    //     // chat.setApplicationDialogInfo()
    //     // console.info(chat.getDialogId())

    //     // var chat = new exports.ChatService()

    //     // console.info(chat.loadChat("chat41"))
    // });

    // im.component.dialog

    // BX.Runtime.loadExtension('im.component.dialog').then((exports) => {
    //     console.info(exports);

    //     // var chat = new exports.MessengerApplication({node: "#mess", userId: 1, dialogId: "chat41"});

    //     // chat.setApplicationDialogInfo()
    //     // console.info(chat.getDialogId())

    //     // var chat = new exports.ChatService()

    //     // console.info(chat.loadChat("chat41"))
    // });

    // BX.IM.openMessengerSlider("chat41")
</script>

<script>
    window.onload = () => {
    // BX.Messenger.Application.Launch('messenger', {node: '#mess', dialogId: "1", userId: 1, isMessenger: true})
    //         .then(application => console.log('Application Sidebar v2 launched', application))
    //     ;
}
</script>


<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>