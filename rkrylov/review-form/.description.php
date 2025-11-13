<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arComponentDescription = array(
  "NAME" => "Форма добавления отзыва",
  "DESCRIPTION" => "Компонент формы для добавления отзывов с сохранением в инфоблок",
  "ICON" => "/images/icon.gif",
  "CACHE_PATH" => "Y",
  "SORT" => 10,
  "PATH" => array(
    "ID" => "rkrylov",
    "NAME" => "Rkrylov",
    "CHILD" => array(
      "ID" => "review",
      "NAME" => "Отзывы",
      "SORT" => 10,
    ),
  ),
);
