[CmdletBinding()]
param()

Set-StrictMode -Version Latest
$ErrorActionPreference = 'Stop'

$repositoryRoot = Split-Path -Parent $PSScriptRoot
$buildRoot = Join-Path $repositoryRoot '.marketplace-build'
$packageDirectory = Join-Path $buildRoot '.last_version'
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
    '.settings.php',
    'install/index.php',
    'install/version.php',
    'lang/ru/install/index.php',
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

if (Test-Path -LiteralPath $buildRoot) {
    Remove-Item -LiteralPath $buildRoot -Recurse -Force
}

if (Test-Path -LiteralPath $archivePath) {
    Remove-Item -LiteralPath $archivePath -Force
}

New-Item -ItemType Directory -Path $packageDirectory -Force | Out-Null

foreach ($item in $items) {
    $sourcePath = Join-Path $repositoryRoot $item
    $destinationPath = Join-Path $packageDirectory $item

    Copy-Item -LiteralPath $sourcePath -Destination $destinationPath -Recurse -Force
}

# Сохраняем лицензию вместе с полной сборкой.
$licensePath = Join-Path $repositoryRoot 'LICENSE'
if (Test-Path -LiteralPath $licensePath -PathType Leaf) {
    Copy-Item -LiteralPath $licensePath -Destination (Join-Path $packageDirectory 'LICENSE') -Force
}

# Проверяем, что скрытая конфигурация действительно попала в staging-каталог.
$stagedSettings = Join-Path $packageDirectory '.settings.php'
if (-not (Test-Path -LiteralPath $stagedSettings -PathType Leaf)) {
    throw 'Скрытый файл .settings.php не скопирован в сборку.'
}

Add-Type -AssemblyName System.IO.Compression.FileSystem

# Compress-Archive исключает скрытые файлы. ZipFile.CreateFromDirectory их сохраняет.
# Архив формируется из временного корня, чтобы .last_version остался верхней папкой.
[System.IO.Compression.ZipFile]::CreateFromDirectory(
    $buildRoot,
    $archivePath,
    [System.IO.Compression.CompressionLevel]::Optimal,
    $false
)

$archive = [System.IO.Compression.ZipFile]::OpenRead($archivePath)

try {
    $expectedEntries = @(
        '.last_version/.settings.php',
        '.last_version/install/index.php',
        '.last_version/install/version.php',
        '.last_version/lang/ru/install/index.php',
        '.last_version/install/js/codematrix/innfill/script.js',
        '.last_version/lib/Controller/Dadata.php'
    )

    $archiveEntries = @{}
    foreach ($entry in $archive.Entries) {
        $archiveEntries[$entry.FullName] = $true
    }

    foreach ($expectedEntry in $expectedEntries) {
        if (-not $archiveEntries.ContainsKey($expectedEntry)) {
            throw "В архиве отсутствует обязательный файл: $expectedEntry"
        }
    }

    $unexpectedEntries = @(
        $archive.Entries |
            Where-Object {
                $_.FullName -match '^\.last_version/(tests|\.github|docs|tools)/'
            }
    )

    if ($unexpectedEntries.Count -gt 0) {
        throw "В архив попали файлы разработки: $($unexpectedEntries.FullName -join ', ')"
    }

    $moduleLanguageEntry = $archive.GetEntry('.last_version/lang/ru/install/index.php')
    $languageReader = [System.IO.StreamReader]::new($moduleLanguageEntry.Open())

    try {
        $archivedLanguageContent = $languageReader.ReadToEnd()
    }
    finally {
        $languageReader.Dispose()
    }

    if ($archivedLanguageContent -notmatch [regex]::Escape("CodeMatrix INNFill — заполнение реквизитов по ИНН")) {
        throw 'В архиве отсутствует требуемое маркетинговое название модуля.'
    }

    $versionEntry = $archive.GetEntry('.last_version/install/version.php')
    $reader = [System.IO.StreamReader]::new($versionEntry.Open())

    try {
        $archivedVersionContent = $reader.ReadToEnd()
    }
    finally {
        $reader.Dispose()
    }

    $escapedVersion = [regex]::Escape($version)
    if ($archivedVersionContent -notmatch ('"VERSION"\s*=>\s*"' + $escapedVersion + '"')) {
        throw "В архив попала версия, отличающаяся от метаданных: $version"
    }
}
finally {
    $archive.Dispose()
}

Write-Host "Сборка Marketplace готова: $archivePath"
Write-Host "Версия модуля: $version"
Write-Host 'Проверены .settings.php, установщик, JS, контроллер, версия и отсутствие файлов разработки.'
