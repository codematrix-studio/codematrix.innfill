<?php

namespace Skyweb24\DaData\Model;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\BooleanField;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\Validators\LengthValidator;

/**
 * Class FormAnswerTable
 *
 * Fields:
 * <ul>
 * <li> ID int mandatory
 * <li> FIELD_ID int optional default 0
 * <li> TIMESTAMP_X datetime optional
 * <li> MESSAGE text optional
 * <li> C_SORT int optional default 100
 * <li> ACTIVE bool ('N', 'Y') optional default 'Y'
 * <li> VALUE string(255) optional
 * <li> FIELD_TYPE string(255) optional default 'text'
 * <li> FIELD_WIDTH int optional
 * <li> FIELD_HEIGHT int optional
 * <li> FIELD_PARAM text optional
 * </ul>
 *
 * @package Bitrix\Form
 **/

class FormAnswerTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'b_form_answer';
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
                'ID',
                [
                    'primary' => true,
                    'autocomplete' => true,
                    'title' => Loc::getMessage('ANSWER_ENTITY_ID_FIELD'),
                ]
            ),
            new IntegerField(
                'FIELD_ID',
                [
                    'default' => 0,
                    'title' => Loc::getMessage('ANSWER_ENTITY_FIELD_ID_FIELD'),
                ]
            ),
            new DatetimeField(
                'TIMESTAMP_X',
                [
                    'title' => Loc::getMessage('ANSWER_ENTITY_TIMESTAMP_X_FIELD'),
                ]
            ),
            new TextField(
                'MESSAGE',
                [
                    'title' => Loc::getMessage('ANSWER_ENTITY_MESSAGE_FIELD'),
                ]
            ),
            new IntegerField(
                'C_SORT',
                [
                    'default' => 100,
                    'title' => Loc::getMessage('ANSWER_ENTITY_C_SORT_FIELD'),
                ]
            ),
            new BooleanField(
                'ACTIVE',
                [
                    'values' => ['N', 'Y'],
                    'default' => 'Y',
                    'title' => Loc::getMessage('ANSWER_ENTITY_ACTIVE_FIELD'),
                ]
            ),
            new StringField(
                'VALUE',
                [
                    'validation' => function()
                    {
                        return[
                            new LengthValidator(null, 255),
                        ];
                    },
                    'title' => Loc::getMessage('ANSWER_ENTITY_VALUE_FIELD'),
                ]
            ),
            new StringField(
                'FIELD_TYPE',
                [
                    'default' => 'text',
                    'validation' => function()
                    {
                        return[
                            new LengthValidator(null, 255),
                        ];
                    },
                    'title' => Loc::getMessage('ANSWER_ENTITY_FIELD_TYPE_FIELD'),
                ]
            ),
            new IntegerField(
                'FIELD_WIDTH',
                [
                    'title' => Loc::getMessage('ANSWER_ENTITY_FIELD_WIDTH_FIELD'),
                ]
            ),
            new IntegerField(
                'FIELD_HEIGHT',
                [
                    'title' => Loc::getMessage('ANSWER_ENTITY_FIELD_HEIGHT_FIELD'),
                ]
            ),
            new TextField(
                'FIELD_PARAM',
                [
                    'title' => Loc::getMessage('ANSWER_ENTITY_FIELD_PARAM_FIELD'),
                ]
            ),
        ];
    }
}