[CmdletBinding()]
param()

Set-StrictMode -Version Latest
$ErrorActionPreference = 'Stop'

$repositoryRoot = Split-Path -Parent $PSScriptRoot
$packageDirectory = Join-Path $repositoryRoot '.last_version'
$archivePath = Join-Path $repositoryRoot '.last_version.zip'
$versionFile = Join-Path $repositoryRoot 'install/version.php'

if (-not (Test-Path -LiteralPath $versionFile -PathType Leaf)) {
    throw "Не найден файл версии: $versionFile"
}

$versionContent = Get-Content -LiteralPath $versionFile -Raw -Encoding UTF8
$versionMatch = [regex]::Match(
    $versionContent,
    '"VERSION"\s*=>\s*"(?<version>[^"]+)"'
)

if (-not $versionMatch.Success) {
    throw 'Не удалось прочитать VERSION. Для Marketplace используются двойные кавычки в install/version.php.'
}

$version = $versionMatch.Groups['version'].Value

# В архив попадают только файлы, необходимые установленному модулю.
# Репозиторные тесты, CI, документация разработки и Git-метаданные не включаются.
$items = @(
    '.settings.php',
    'include.php',
    'options.php',
    'install',
    'lang',
    'lib'
)

foreach ($item in $items) {
    $sourcePath = Join-Path $repositoryRoot $item

    if (-not (Test-Path -LiteralPath $sourcePath)) {
        throw "Не найден обязательный элемент модуля: $item"
    }
}

$requiredFiles = @(
    'install/index.php',
    'install/version.php',
    'install/js/codematrix/innfill/script.js',
    'lang/ru/options.php',
    'lang/en/options.php',
    'lib/Controller/Dadata.php'
)

foreach ($relativePath in $requiredFiles) {
    $sourcePath = Join-Path $repositoryRoot $relativePath

    if (-not (Test-Path -LiteralPath $sourcePath -PathType Leaf)) {
        throw "Не найден обязательный файл модуля: $relativePath"
    }
}

if (Test-Path -LiteralPath $packageDirectory) {
    Remove-Item -LiteralPath $packageDirectory -Recurse -Force
}

if (Test-Path -LiteralPath $archivePath) {
    Remove-Item -LiteralPath $archivePath -Force
}

New-Item -ItemType Directory -Path $packageDirectory | Out-Null

foreach ($item in $items) {
    Copy-Item -LiteralPath (Join-Path $repositoryRoot $item) -Destination $packageDirectory -Recurse -Force
}

# Сохраняем лицензию вместе с полным дистрибутивом.
$licensePath = Join-Path $repositoryRoot 'LICENSE'
if (Test-Path -LiteralPath $licensePath -PathType Leaf) {
    Copy-Item -LiteralPath $licensePath -Destination $packageDirectory -Force
}

# Архив должен содержать каталог .last_version на верхнем уровне.
Compress-Archive -Path $packageDirectory -DestinationPath $archivePath -CompressionLevel Optimal

Add-Type -AssemblyName System.IO.Compression.FileSystem
$archive = [System.IO.Compression.ZipFile]::OpenRead($archivePath)

try {
    $expectedEntry = '.last_version/install/version.php'
    $entry = $archive.Entries | Where-Object { $_.FullName -eq $expectedEntry }

    if (-not $entry) {
        throw "В архиве отсутствует обязательный файл: $expectedEntry"
    }
}
finally {
    $archive.Dispose()
}

Write-Host "Сборка Marketplace готова: $archivePath"
Write-Host "Версия модуля: $version"
Write-Host "Структура архива проверена: .last_version/install/version.php"
