<?php
namespace Skyweb24\DaData\Model;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\Validators\LengthValidator;
use Bitrix\Main\ORM\Query\Join;
use Bitrix\Main\Type\DateTime;

/**
 * Class FormsTable
 *
 * Fields:
 * <ul>
 * <li> id int mandatory
 * <li> active int mandatory
 * <li> priority int mandatory
 * <li> form_name string(255) mandatory
 * <li> form_type_id int mandatory
 * <li> form_data text mandatory
 * <li> created_at datetime optional default current datetime
 * </ul>
 *
 * @package Bitrix\Dadata
 **/

class FormsTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'skyweb24_dadata_forms';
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
                    'title' => Loc::getMessage('FORMS_ENTITY_ID_FIELD'),
                ]
            ),
            new IntegerField(
                'active',
                [
                    'required' => true,
                    'title' => Loc::getMessage('FORMS_ENTITY_ACTIVE_FIELD'),
                ]
            ),
            new IntegerField(
                'priority',
                [
                    'required' => true,
                    'title' => Loc::getMessage('FORMS_ENTITY_PRIORITY_FIELD'),
                ]
            ),
            new StringField(
                'form_name',
                [
                    'required' => true,
                    'validation' => function()
                    {
                        return[
                            new LengthValidator(null, 255),
                        ];
                    },
                    'title' => Loc::getMessage('FORMS_ENTITY_FORM_NAME_FIELD'),
                ]
            ),
            new IntegerField(
                'form_type_id',
                [
                    'required' => true,
                    'title' => Loc::getMessage('FORMS_ENTITY_FORM_TYPE_ID_FIELD'),
                ]
            ),
            new TextField(
                'form_data',
                [
                    'required' => true,
                    'title' => Loc::getMessage('FORMS_ENTITY_FORM_DATA_FIELD'),
                ]
            ),
            new DatetimeField(
                'created_at',
                [
                    'default' => function()
                    {
                        return new DateTime();
                    },
                    'title' => Loc::getMessage('FORMS_ENTITY_CREATED_AT_FIELD'),
                ]
            ),
            (new Reference(
                'formType',
                FormTypesTable::class,
                Join::on('this.form_type_id', 'ref.id'),
            ))->configureJoinType(Join::TYPE_LEFT)
        ];
    }
}