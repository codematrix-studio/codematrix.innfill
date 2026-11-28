# Особенности разработки

---
Для тестирования и разработки необходимо окружение bitrix. Для этого весь код обернут
в оболочку модуля Битрикс и в файле include подключаются зависимости composer.

# Этапы деплоя для разработки

---
## 1. Установка 

1.1. Создать директорию модуля ```\bitrix\modules\skyweb24.bitrix_bus_modules_core```.<br>
1.2. В пустой директории выполнить ```git clone``` текущего репозитория.<br>
1.3. Установить зависимости composer ```composer i```. <br>
1.4. Зайти на страницу установленных решений bitrix, установить текущий модуль. <br>
1.5. На любой странице вызвать модуль ```\Bitrix\Main\Loader::includeModule("skyweb24.bitrix_bus_modules_core");```

> Таким образом все классы находящиеся в директории src будут доступны на странице, где подключен модуль.

## 2. Внедрение пакета в модуль bitrix

2.1. Установить композер (возможно на проекте уже установлен глобально)<br>
2.2. Установить пакет php-scoper ```composer global require humbug/php-scoper``` (возможно на проекте уже установлен глобально)<br>
2.3. Создать composer.json внутри модуля ```touch composer.json``` <br>
```
{
    "require": {
        "sw24/bitrix-bus-modules-core": "^1.0.0"
    },
    "scripts": {
        "update-vendor-scope": [
            "php8.1  ~/.composer/vendor/bin/php-scoper add-prefix --force",
            "composer dump-autoload -d vendor-scope"
         ]
    }
}
```
2.4. Создать scoper.inc.php ```touch scoper.inc.php``` и скопировать содержимое из ```scoper.inc.example.php```<br>
2.5. Сконфигурировать scoper.inc.php. Заменить "prefix" (Уникальный для модуля namespace по стандартам composer).<br>
```'prefix' => "Skyweb24\\УникальныйНеймcпейсМодуля"```
<br>
2.6. Выполнить команду ```composer install```<br>
2.7. Выполнить команду **инкапсуляции зависимостей** ```composer update-vendor-scope```<br>

> Помни, что при добавлении/обновлении/удалении пакета, необходимо выполнить инкапсуляцию зависимостей.

Добавить подключение зависимостей при подключении модуля в файл include.php (если его нет, то добавить в корне модуля)

> Помни, что файл include.php необходимо завершать строкой ```?>```.

```
require_once __DIR__  . "/vendor-scope/vendor/autoload.php";
```



# Доступные сервисы

---
### Сервис "Информационный блок модуля"
```
Informer::createInfo('skyweb24.popuppro');
```

### Сервис "Регистрация модуля в облаке skyweb24.api.service.bus"
```
$httpClient = (new Bitrix\Main\Web\HttpClient())
    ->setHeader('Content-Type', "application/json")
    ->setTimeout(120);

$client = new \Skyweb24\ChatGptSeo\Core\Service\Api\Client(
    $httpClient,
    (new \Bitrix\Main\License)->getKey(),
    "код модуля"
);

$client->install();
```
Пример реализации в методе при установке модуля через <a href='https://dev.1c-bitrix.ru/learning/course/index.php?COURSE_ID=43&LESSON_ID=14032'>сервис локатор</a>
```
...
function DoInstall()
{
    $this->InstallFiles();
    $this->InstallDB();
    $this->InstallAgents();
    $this->InstallEvents();
    
    // Регистрация модуля
    RegisterModule(self::MODULE_ID);

    // Подлючение модуля который зарегестрировали выше
    \Bitrix\Main\Loader::includeModule(self::MODULE_ID);
    
    // Клиент сконфигурирован в битриксовом "Сервис локатар"
    \Bitrix\Main\DI\ServiceLocator::getInstance()->get(\Skyweb24\УникальныйНеймcпейсМодуля\Core\Service\Api\Client::class)
        ->install();

}
...
```
Сервис локатор
```
[
    ...
    'services' => [
        "value" => [
            \Skyweb24\УникальныйНеймcпейсМодуля\Core\Service\Api\Client::class    => [
                "className"         => \Skyweb24\УникальныйНеймcпейсМодуля\Core\Service\Api\Client::class,
                "constructorParams" => static function () {
            
                    $httpClient = new Bitrix\Main\Web\HttpClient();
                    $httpClient->setHeader('Content-Type', "application/json");
                    $httpClient->setTimeout(120);
            
                    return [
                        $httpClient,
                        (new \Bitrix\Main\License)->getKey(),
                        "код модуля",
                        $_SERVER['SERVER_NAME']
                    ];
                },
            ],
        ]
    ]
    ...
]
```
Пример реализации в методе при установке модуля без "сервис локатора"
```
...
function DoInstall()
{
    $this->InstallFiles();
    $this->InstallDB();
    $this->InstallAgents();
    $this->InstallEvents();
    
    // Регистрация модуля
    RegisterModule(self::MODULE_ID);

    // Подлючение модуля который зарегестрировали выше
    \Bitrix\Main\Loader::includeModule(self::MODULE_ID);
    
   
    $httpClient = (new Bitrix\Main\Web\HttpClient())
        ->setHeader('Content-Type', "application/json")
        ->setTimeout(120);
    
    $client = new \Skyweb24\УникальныйНеймcпейсМодуля\Core\Service\Api\Client(
        $httpClient,
        (new \Bitrix\Main\License)->getKey(),
        "код модуля",
        $_SERVER['SERVER_NAME']
    );
    
    $client->install();
}
...
```