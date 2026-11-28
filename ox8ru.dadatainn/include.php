<?php
use Bitrix\Main\Loader;

Loader::registerAutoLoadClasses('ox8ru.dadatainn', [
    '\Ox8ru\DadataInn\EventHandlers'                 => 'lib/eventhandlers.php',
    '\Ox8ru\DadataInn\Internals\SettingsTable'       => 'lib/internals/settingstable.php',
]);
