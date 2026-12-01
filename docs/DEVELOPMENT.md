# Разработка и проверки

## Автоматические проверки

Тесты и конфигурация CI хранятся в Git-репозитории. Они не являются частью установленного модуля и не должны попадать в Marketplace-архив.

Локальный запуск из корня репозитория:

```bash
php tests/run.php
php tests/controller-validation.php
php tests/controller-api.php
php tests/installer-lifecycle.php
node tests/javascript.js
node --check install/js/codematrix/innfill/script.js
```

Проверка синтаксиса всех PHP-файлов и матрица PHP 8.1–8.5 выполняются workflow `.github/workflows/php-lint.yml`. Полная конфигурация запускается GitHub Actions при push и pull request.

Интеграционный smoke test требует установленного Bitrix и запускается только на тестовом стенде:

```bash
php tests/bitrix/settings-smoke.php /path/to/document/root SITE_ID PERSON_TYPE_ID
```

Сценарий проверяет интеграцию настроек с Sale API и не заменяет ручную проверку оформления заказа. Повторная проверка DaData на стенде не является частью каждого релиза: её выполняют при изменениях соответствующей интеграции.

## Сборка Marketplace

На Windows с PowerShell 7:

```powershell
./tools/build-marketplace.ps1
```

Сборщик формирует `.last_version.zip` и проверяет обязательные файлы, включая скрытый `.settings.php`, а также версию модуля. В архив попадают только `.settings.php`, `include.php`, `options.php`, каталоги `install`, `lang`, `lib` и `LICENSE`. Это правило белого списка является окончательным контролем состава пакета; `.distignore` дополнительно документирует исключения для инструментов упаковки, которые его поддерживают.

Не добавляйте тесты, CI, документацию разработки и инструменты сборки в каталог установленного модуля. При добавлении новых runtime-файлов обновляйте список `$items` и `$requiredFiles` в `tools/build-marketplace.ps1`, а также проверяйте состав ZIP.

## Выпуск

1. Завершить автоматические проверки на поддерживаемых версиях PHP.
2. Проверить сборку Marketplace и наличие обязательных файлов в архиве.
3. Сверить `install/version.php`, `CHANGELOG.md` и имя CI artifact.
4. Создать версионный Git-тег и GitHub Release только после попадания проверенного коммита в `main`.
5. Прикрепить собранный `.last_version.zip` к релизу, если он предназначен для скачивания пользователями.
