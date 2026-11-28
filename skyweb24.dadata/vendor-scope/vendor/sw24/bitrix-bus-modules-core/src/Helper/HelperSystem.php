<?php

namespace Skyweb24\DaData\Core\Helper;

use Skyweb24\DaData\Core\Service\ServiceLang;
class HelperSystem
{
    public static function getBitrixLicenseKey()
    {
        if (!\class_exists(\Bitrix\Main\License::class)) {
            require_once \Bitrix\Main\Application::getDocumentRoot() . "/bitrix/modules/main/classes/general/update_client.php";
            return \Skyweb24\DaData\CUpdateClient::GetLicenseKey();
        }
        return (new \Bitrix\Main\License())->getKey();
    }
    public static function getBitrixVersion() : string
    {
        return SM_VERSION;
    }
    public static function getPhpVersion()
    {
        return \phpversion();
    }
    public static function isMeetPhp(string $v) : bool
    {
        return \version_compare(\phpversion(), $v, ">=");
    }
    public static function isMeetBitrixVersion(string $v) : bool
    {
        return \version_compare(self::getBitrixVersion(), $v, ">=");
    }
    public static function isMeetRequirements(string $php = "8.1.0", string $bitrixVersion = "22.0.0") : bool
    {
        if (!self::isMeetPhp($php) or !self::isMeetBitrixVersion($bitrixVersion)) {
            return \false;
        }
        return \true;
    }
    public static function getMessageIsNotMeetRequirement() : ?string
    {
        return ServiceLang::getInstance()->getMessage("INSTALL_IS_NOT_MEET_REQUIREMENTS");
    }
    public static function moduleIsDemo(string $moduleCode) : bool
    {
        if ($object = \CModule::CreateModuleObject($moduleCode)) {
            if (\defined(\str_replace(".", "_", $object->MODULE_ID) . "_DEMO")) {
                return \true;
            }
        }
        return \false;
    }
}
