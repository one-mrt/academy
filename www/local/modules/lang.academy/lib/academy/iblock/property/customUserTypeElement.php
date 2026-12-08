<?
namespace Lang\Academy\Iblock\Property;

use Bitrix\Main\Loader;

// AddEventHandler('main', 'OnUserTypeBuildList', ['CustomUserTypeElement', 'GetUserTypeDescription']);

class CustomUserTypeElement
{
    const USER_TYPE_ID = 'custom_element';

    // ---------- регистрация типа ----------

    public static function GetUserTypeDescription()
    {
        return [
            'USER_TYPE_ID' => self::USER_TYPE_ID,
            'CLASS_NAME'   => __CLASS__,
            'DESCRIPTION'  => 'Элемент инфоблока (ввод + выбор)',
            'BASE_TYPE'    => 'int',
            'SETTINGS'     => ['IBLOCK_ID' => null],
        ];
    }

    public static function GetDBColumnType($arUserField)
    {
        global $DB;
        switch (strtolower($DB->type)) {
            case 'oracle': return 'number(18)';
            case 'mssql':  return 'int';
            default:       return 'int(18)';
        }
    }

    // ---------- настройки поля (выбор инфоблока) ----------

    public static function PrepareSettings($arUserField)
    {
        return [
            'IBLOCK_ID' => $arUserField['SETTINGS']['IBLOCK_ID'],
        ];
    }

    public static function GetSettingsHTML($arUserField = [], $arHtmlControl = [], $bVarsFromForm = false)
    {
        $settings = self::PrepareSettings($arUserField);
        if ($bVarsFromForm && isset($_REQUEST[$arHtmlControl['NAME']]['IBLOCK_ID']))
            $settings['IBLOCK_ID'] = (int)$_REQUEST[$arHtmlControl['NAME']]['IBLOCK_ID'];

        $html  = '<tr><td class="adm-detail-content-cell-l">Инфоблок:</td><td class="adm-detail-content-cell-r">';
        $html .= '<select name="'.htmlspecialcharsbx($arHtmlControl['NAME']).'[IBLOCK_ID]">';
        $html .= '<option value="0">— не выбран —</option>';

        if (Loader::includeModule('iblock')) {
            $rs = \CIBlock::GetList(['SORT' => 'ASC'], ['CHECK_PERMISSIONS' => 'Y', 'MIN_PERMISSION' => 'R']);
            while ($ib = $rs->GetNext()) {
                $html .= '<option value="'.$ib['ID'].'"'.($ib['ID'] == $settings['IBLOCK_ID'] ? ' selected' : '').'>'
                    . htmlspecialcharsbx('['.$ib['LID'].'] '.$ib['NAME'])
                    . '</option>';
            }
        }

        $html .= '</select></td></tr>';
        return $html;
    }

    // ---------- редактирование: ручной ввод ID + кнопка выбора ----------

    public static function GetEditFormHTML($arUserField, $arHtmlControl)
    {
        return self::renderControl($arUserField, $arHtmlControl['NAME'], $arHtmlControl['VALUE']);
    }

    public static function GetEditFormHTMLMulti($arUserField, $arHtmlControl)
    {
        $values = is_array($arHtmlControl['VALUE']) ? $arHtmlControl['VALUE'] : [$arHtmlControl['VALUE']];
        $html = '';
        foreach ($values as $i => $value) {
            if (is_array($value)) $value = $value['VALUE'];
            $html .= self::renderControl($arUserField, $arHtmlControl['NAME'].'[n'.$i.']', $value);
        }
        return $html;
    }

    private static function renderControl($arUserField, $name, $value)
    {
        $value = $value;
        $cid      = 'ute'.md5($name);   // id контрола — только латиница/цифры (требование скрипта диалога)
        $funcName = 'InS'.md5($cid);    // ровно это имя вызовет окно выбора
        $labelId  = $cid.'_n';

        $elementName = '';
        if ($value > 0 && Loader::includeModule('iblock')) {
            $rs = \CIBlockElement::GetByID($value);
            if ($ar = $rs->GetNext())
                $elementName = $ar['NAME'];
        }

        $iblockId = (int)($arUserField['SETTINGS']['IBLOCK_ID'] ?? 0);
        $url = '/bitrix/admin/iblock_element_search.php?lang='.LANGUAGE_ID.'&IBLOCK_ID='.$iblockId.'&m=y&n='.$cid;

        $html  = '<input type="text" id="'.$cid.'" name="'.htmlspecialcharsbx($name).'" value="'.$value.'" size="10" style="vertical-align:middle">';
        $html .= ' <input type="button" value="Выбрать" onclick="window.__uteWin = window.open(\''.$url.'\', \'\', \'scrollbars=yes,resizable=yes,width=900,height=650\'); window.__uteWin.focus();">';
        $html .= ' <input type="button" value="&times;" onclick="document.getElementById(\''.$cid.'\').value=\'\'; document.getElementById(\''.$labelId.'\').innerHTML=\'\';">';
        $html .= ' <span id="'.$labelId.'" style="color:#808080;vertical-align:middle">'.$elementName.'</span>';
        $html .= '<script>
        window.'.$funcName.' = function(id, name) {
            var el = document.getElementById("'.$cid.'");
            if (el) el.value = id;
            var lb = document.getElementById("'.$labelId.'");
            if (lb) lb.innerHTML = name || "";
            if (window.__uteWin) { try { window.__uteWin.close(); } catch (e) {} window.__uteWin = null; }
        };
        </script>';

        return $html;
    }

    // ---------- прочие режимы ----------

    // проверка при сохранении: элемент должен существовать в привязанном инфоблоке
    public static function CheckFields($arUserField, $value)
    {
        $aMsg = [];
        $value = (int)$value;
        if ($value > 0 && Loader::includeModule('iblock')) {
            $rs = \CIBlockElement::GetList([], [
                'ID' => $value,
                'IBLOCK_ID' => (int)($arUserField['SETTINGS']['IBLOCK_ID'] ?? 0),
            ], false, false, ['ID']);
            if (!$rs->Fetch())
                $aMsg[] = ['id' => $arUserField['FIELD_NAME'], 'text' => 'Элемент #'.$value.' отсутствует в привязанном инфоблоке'];
        }
        return $aMsg;
    }

    // колонка в админском списке: название элемента + ссылка на его редактирование
    public static function GetAdminListViewHTML($arUserField, $arHtmlControl)
    {
        $value = (int)$arHtmlControl['VALUE'];
        if (!$value) return '&nbsp;';
        $rs = \CIBlockElement::GetByID($value);
        if ($ar = $rs->GetNext())
            return '<a href="'.htmlspecialcharsbx(\CIBlock::GetAdminElementEditLink($ar['IBLOCK_ID'], $ar['ID'])).'">'
                .htmlspecialcharsbx($ar['NAME']).'</a>';
        return $value;
    }

    // фильтр в админском списке (поиск по ID)
    public static function GetFilterHTML($arUserField, $arHtmlControl)
    {
        return '<input type="text" name="'.htmlspecialcharsbx($arHtmlControl['NAME']).'" value="'
            .htmlspecialcharsbx($arHtmlControl['VALUE']).'" size="10">';
    }

    // публичная часть
    public static function GetPublicViewHTML($arUserField, $arHtmlControl)
    {
        $value = (int)$arHtmlControl['VALUE'];
        if (!$value) return '';
        if (!Loader::includeModule('iblock')) return $value;
        $rs = \CIBlockElement::GetByID($value);
        if ($ar = $rs->GetNext()) return htmlspecialcharsbx($ar['NAME']);
        return $value;
    }

    public static function getPublicEdit($arUserField, $arHtmlControl)
    {
        return '<input type="text" name="'.htmlspecialcharsbx($arHtmlControl['NAME'] ?? '').'" value="'
            .(int)($arHtmlControl['VALUE'] ?? '').'" size="10">';
    }
}