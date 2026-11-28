<?php

use Bitrix\Main\Loader;

// Регистрируем пространство имён модуля для автозагрузки классов из /lib/.
Loader::registerNamespace('CodeMatrix\\InnFill', __DIR__ . '/lib');
