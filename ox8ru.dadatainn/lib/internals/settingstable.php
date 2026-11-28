<?php
namespace Ox8ru\DadataInn\Internals;

use Bitrix\Main\Entity;
use Bitrix\Main\ORM\Data\DataManager;

class SettingsTable extends DataManager
{
    public static function getTableName()
    {
        return 'ox8ru_dadata_inn_settings';
    }

    public static function getMap()
    {
        return [
            new Entity\IntegerField('ID', [
                'primary'      => true,
                'autocomplete' => true,
            ]),

            new Entity\StringField('SITE_ID', [
                'required' => true,
                'validation' => function () {
                    return [
                        function ($value) {
                            return strlen($value) <= 2
                                ? true
                                : 'SITE_ID too long';
                        },
                    ];
                },
            ]),

            new Entity\BooleanField('ACTIVE', [
                'values'  => ['N', 'Y'],
                'default' => 'Y',
            ]),
			new Entity\BooleanField('JQUERY', [
                'values'  => ['N', 'Y'],
                'default' => 'Y',
            ]),
            new Entity\StringField('ORDER_PATH', [
                'required' => true,
                'default'  => '/order/',
            ]),

            new Entity\StringField('API_TOKEN', [
                'required' => true,
            ]),

            new Entity\IntegerField('INN_PROP_ID', [
                'required' => true,
            ]),
            new Entity\IntegerField('NAME_PROP_ID'),
            new Entity\IntegerField('ADDRESS_PROP_ID'),
            new Entity\IntegerField('KPP_PROP_ID'),

            new Entity\DatetimeField('DATE_UPDATE', [
                'default' => new \Bitrix\Main\Type\DateTime(),
            ]),
        ];
    }
}
