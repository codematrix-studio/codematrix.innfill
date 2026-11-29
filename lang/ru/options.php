<?php

declare(strict_types=1);

$MESS['CODEMATRIX_INNFILL_TAB_SETTINGS_TITLE'] = 'Настройки автозаполнения реквизитов DaData';
$MESS['CODEMATRIX_INNFILL_OPT_ENABLED'] = 'Включить автозаполнение для выбранного сайта';
$MESS['CODEMATRIX_INNFILL_OPT_API_KEY'] = 'API-ключ DaData';
$MESS['CODEMATRIX_INNFILL_API_KEY_SAVED'] = 'Ключ сохранён. Оставьте поле пустым, чтобы не менять его';
$MESS['CODEMATRIX_INNFILL_API_KEY_EMPTY'] = 'Введите API-ключ DaData';
$MESS['CODEMATRIX_INNFILL_API_KEY_HINT'] = 'Ключ хранится отдельно для каждого сайта. Пустое поле не изменяет сохранённый ключ.';
$MESS['CODEMATRIX_INNFILL_CLEAR_API_KEY'] = 'Удалить ключ для этого сайта (не использовать общий ключ)';
$MESS['CODEMATRIX_INNFILL_DADATA_HINT'] = 'Для работы модуля необходим API-ключ сервиса <a href="https://dadata.ru/api/find-party/" target="_blank" rel="noopener noreferrer">DaData</a>.';
$MESS['CODEMATRIX_INNFILL_SETTINGS_INTRO'] = 'Настройки применяются отдельно к каждому сайту и типу плательщика. Привязка реквизитов выполняется по ID свойств заказа.';
$MESS['CODEMATRIX_INNFILL_SITE_SETTINGS'] = 'Выбор сайта';
$MESS['CODEMATRIX_INNFILL_API_SETTINGS'] = 'Параметры автозаполнения';
$MESS['CODEMATRIX_INNFILL_ORDER_SETTINGS'] = 'Настройки заказа';
$MESS['CODEMATRIX_INNFILL_MAPPING_SETTINGS'] = 'Сопоставление реквизитов с полями заказа';
$MESS['CODEMATRIX_INNFILL_SITE'] = 'Сайт';
$MESS['CODEMATRIX_INNFILL_PERSON_TYPE'] = 'Тип плательщика';
$MESS['CODEMATRIX_INNFILL_PROPERTY_NOT_SELECTED'] = 'Не выбрано';
$MESS['CODEMATRIX_INNFILL_SAVE_MAPPING'] = 'Сохранить сопоставление';
$MESS['CODEMATRIX_INNFILL_SITE_SAVED'] = 'Настройки сайта сохранены.';
$MESS['CODEMATRIX_INNFILL_MAPPING_SAVED'] = 'Сопоставление свойств заказа сохранено.';
$MESS['CODEMATRIX_INNFILL_ERROR'] = 'Не удалось сохранить настройки';
$MESS['CODEMATRIX_INNFILL_NO_SITES'] = 'В системе нет активных сайтов.';
$MESS['CODEMATRIX_INNFILL_NO_PERSON_TYPES'] = 'Для выбранного сайта не настроены активные типы плательщиков.';
$MESS['CODEMATRIX_INNFILL_MODULE_NOT_INSTALLED'] = 'Модуль не установлен.';
$MESS['CODEMATRIX_INNFILL_SALE_MODULE_REQUIRED'] = 'Для настройки и работы модуля необходимо установить модуль интернет-магазина Sale.';

$MESS['CODEMATRIX_INNFILL_SETTINGS_CLASS_NOT_FOUND'] = 'Не удалось загрузить класс настроек модуля. Проверьте наличие файла lib/Settings.php.';
$MESS['CODEMATRIX_INNFILL_SITE_UNAVAILABLE'] = 'Выбранный сайт недоступен. Обновите страницу и повторите действие.';
$MESS['CODEMATRIX_INNFILL_PERSON_TYPE_UNAVAILABLE'] = 'Выбранный тип плательщика недоступен для этого сайта. Обновите страницу и повторите действие.';
$MESS['CODEMATRIX_INNFILL_ORDER_PATHS'] = 'Пути оформления заказа';
$MESS['CODEMATRIX_INNFILL_ORDER_PATHS_HINT'] = 'Укажите по одному пути на строку, например /personal/order/make и /order. Путь должен начинаться с /. Параметры запроса, маски и фрагменты не поддерживаются. Пустой список отключает подключение скрипта на страницах оформления заказа.';
$MESS['CODEMATRIX_INNFILL_MAPPING_HINT'] = 'Укажите сопоставление вручную, если хотите управлять заполнением реквизитов. Если поле не настроено, в публичной форме оформления заказа модуль попробует подобрать подходящее свойство автоматически.';

$MESS['CODEMATRIX_INNFILL_FIELD_INN'] = 'ИНН';
$MESS['CODEMATRIX_INNFILL_FIELD_NAME'] = 'Название организации';
$MESS['CODEMATRIX_INNFILL_FIELD_KPP'] = 'КПП';
$MESS['CODEMATRIX_INNFILL_FIELD_OGRN'] = 'ОГРН';
$MESS['CODEMATRIX_INNFILL_FIELD_ADDRESS'] = 'Юридический адрес';
