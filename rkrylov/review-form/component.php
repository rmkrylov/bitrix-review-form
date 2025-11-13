<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;

if (!Loader::includeModule('iblock')) {
  ShowError('Не удалось подключить необходимые модули');
  return;
}

$arResult = array(
  'SUCCESS' => false,
  'ERROR' => '',
  'MESSAGE' => ''
);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['review_form_submit'])) {
  $iblockId = intval($arParams['IBLOCK_ID']);

  if (!$iblockId) {
    $arResult['ERROR'] = 'Не указан ID инфоблока';
  } else {
    $name = trim($_POST['review_name'] ?? '');
    $pluses = trim($_POST['review_pluses'] ?? '');
    $minuses = trim($_POST['review_minuses'] ?? '');
    $review = trim($_POST['review_text'] ?? '');

    if (empty($name)) {
      $arResult['ERROR'] = 'Не заполнено поле "Имя"';
    } elseif (empty($review)) {
      $arResult['ERROR'] = 'Не заполнено поле "Отзыв"';
    } else {
      $arFields = array(
        'IBLOCK_ID' => $iblockId,
        'NAME' => $name,
        'ACTIVE' => 'N',
        'PROPERTY_VALUES' => array(
          $arParams['FIELD_NAME'] => $name,
          $arParams['FIELD_PLUSES'] => $pluses,
          $arParams['FIELD_MINUSES'] => $minuses,
          $arParams['FIELD_REVIEW'] => $review,
        )
      );

      $el = new CIBlockElement;
      if ($elementId = $el->Add($arFields)) {
        $arResult['SUCCESS'] = true;
        $arResult['MESSAGE'] = 'Спасибо! Ваш отзыв отправлен на модерацию.';
      } else {
        $arResult['ERROR'] = $el->LAST_ERROR ?: 'Ошибка при сохранении отзыва';
      }
    }
  }
}

$this->IncludeComponentTemplate();
