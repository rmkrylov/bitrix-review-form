<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arComponentParameters = array(
  "GROUPS" => array(
    "MAIN" => array(
      "NAME" => "Основные параметры",
      "SORT" => 100,
    ),
    "FIELDS" => array(
      "NAME" => "Поля формы",
      "SORT" => 200,
    ),
  ),
  "PARAMETERS" => array(
    "IBLOCK_ID" => array(
      "PARENT" => "MAIN",
      "NAME" => "ID инфоблока",
      "TYPE" => "STRING",
      "DEFAULT" => "6",
    ),
    "FIELD_NAME" => array(
      "PARENT" => "FIELDS",
      "NAME" => "Код свойства для имени",
      "TYPE" => "STRING",
      "DEFAULT" => "FIO",
    ),
    "FIELD_PLUSES" => array(
      "PARENT" => "FIELDS",
      "NAME" => "Код свойства для плюсов",
      "TYPE" => "STRING",
      "DEFAULT" => "ADV",
    ),
    "FIELD_MINUSES" => array(
      "PARENT" => "FIELDS",
      "NAME" => "Код свойства для минусов",
      "TYPE" => "STRING",
      "DEFAULT" => "FWS",
    ),
    "FIELD_REVIEW" => array(
      "PARENT" => "FIELDS",
      "NAME" => "Код свойства для отзыва",
      "TYPE" => "STRING",
      "DEFAULT" => "CMT",
    ),
    "CACHE_TIME" => array(
      "DEFAULT" => 3600,
    ),
  ),
);
