<?php
namespace Skyweb24\DaData\Model;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\Validators\LengthValidator;

/**
 * Class FormTypesTable
 *
 * Fields:
 * <ul>
 * <li> id int mandatory
 * <li> type_code string(30) mandatory
 * </ul>
 *
 * @package Bitrix\Dadata
 **/

class FormTypesTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'skyweb24_dadata_form_types';
    }

    /**
     * Returns entity map definition.
     *
     * @return array
     */
    public static function getMap()
    {
        return [
            new IntegerField(
                'id',
                [
                    'primary' => true,
                    'autocomplete' => true,
                    'title' => Loc::getMessage('FORM_TYPES_ENTITY_ID_FIELD'),
                ]
            ),
            new StringField(
                'type_code',
                [
                    'required' => true,
                    'validation' => function()
                    {
                        return[
                            new LengthValidator(null, 30),
                        ];
                    },
                    'title' => Loc::getMessage('FORM_TYPES_ENTITY_TYPE_CODE_FIELD'),
                ]
            ),
        ];
    }
}