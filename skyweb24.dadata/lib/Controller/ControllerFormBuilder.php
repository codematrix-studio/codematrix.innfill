<?php

namespace Skyweb24\DaData\Controller;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Engine\ActionFilter\Authentication;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Sale\Property;
use Skyweb24\DaData\Aggregator\AggregatorDaDataActionsByGroup;
use Skyweb24\DaData\DTO\DtoDaDataError;
use Skyweb24\DaData\Model\FormAnswerTable;
use Skyweb24\DaData\Repository\RepositoryFormsTable;
use Skyweb24\DaData\Repository\RepositoryFormTypesTable;
use Skyweb24\DaData\Response\Response;

class ControllerFormBuilder extends Controller
{
    private string $moduleId = 'skyweb24.dadata';

    public function getSitesAction(): array
    {
        $sites = \Bitrix\Main\SiteTable::getList([
            'select' => ['LID', 'NAME'],
            'filter' => [
                'ACTIVE' => 'Y'
            ]
        ])->fetchAll();

        foreach ($sites as $site) {
            $result[] = [
                'id' => $site['LID'],
                'label' => '[' . $site['LID'] . '] ' . $site['NAME']
            ];
        }

        return $result ?? [];
    }

    public function getWebFormsAction(): array
    {
        if(Loader::includeModule('form')) {
            $rsForms = \CForm::GetList($by = "s_id", $order = "desc");

            while ($form = $rsForms->Fetch()) {
                $result[] = [
                    'id' => $form['ID'],
                    'label' => '[' . $form['ID'] . '] ' . $form['NAME']
                ];
            }
        }

        return $result ?? [];
    }

    public function getActionParamsAction($actionName): array
    {
        $className = explode(':', $actionName);
        $className = 'Skyweb24\DaData\DTO\DtoDaData' . ucfirst($className[0]) . ucfirst($className[1]);

        if ($class = new $className()) {
            return [
                'params' => $class->getParams(),
                'documentation' => $class->getDocumentation(),
                'price' => $class->getPrice()
            ];
        }
        return [];
    }

    public function saveFormAction(string $formName, bool $active, int $priority, string $formType, array $data = [], int $formId = null)
    {
        $repositoryForms = new RepositoryFormsTable();
        $repositoryFormTypes = new RepositoryFormTypesTable();

        if (!$data['fields']) $data['fields'] = [];
        $payload = [
            "active" => $active,
            "priority" => $priority,
            "form_name" => $formName,
            "form_type_id" => $repositoryFormTypes->getByCode($formType)->id,
            "form_data" => serialize($data)
        ];
        if ($formId !== null) {
            $repositoryForms->update($formId, $payload);
            $addedForm['id'] = $formId;
        } else {
            $repositoryForms->add($payload);
            $addedForm = $repositoryForms->getAll(['select' => ['id'], 'order' => ['id' => 'desc'], 'limit' => 1])->fetch();
        }
        $repositoryForms->cleanCache();
        return $addedForm['id'];
    }

    public function getRegisterFormFieldsAction()
    {
        $fields = [
            ['type' => 'STRING', 'id' => 'LOGIN', 'name' => Loc::getMessage('REGISTER_FIELD_LOGIN')],
            ['type' => 'STRING', 'id' => 'EMAIL', 'name' => Loc::getMessage('REGISTER_FIELD_EMAIL')],
            ['type' => 'STRING', 'id' => 'TITLE', 'name' => Loc::getMessage('REGISTER_FIELD_TITLE')],
            ['type' => 'STRING', 'id' => 'NAME', 'name' => Loc::getMessage('REGISTER_FIELD_NAME')],
            ['type' => 'STRING', 'id' => 'SECOND_NAME', 'name' => Loc::getMessage('REGISTER_FIELD_SECOND_NAME')],
            ['type' => 'STRING', 'id' => 'LAST_NAME', 'name' => Loc::getMessage('REGISTER_FIELD_LAST_NAME')],
            ['type' => 'STRING', 'id' => 'PERSONAL_PROFESSION', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_PROFESSION')],
            ['type' => 'STRING', 'id' => 'PERSONAL_WWW', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_WWW')],
            ['type' => 'STRING', 'id' => 'PERSONAL_ICQ', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_ICQ')],
//            ['type' => 'DROPDOWN', 'id' => 'PERSONAL_GENDER', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_GENDER')],
//            ['type' => 'DATE', 'id' => 'PERSONAL_BIRTHDAY', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_BIRTHDAY')],
            ['type' => 'STRING', 'id' => 'PERSONAL_PHONE', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_PHONE')],
            ['type' => 'STRING', 'id' => 'PERSONAL_FAX', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_FAX')],
            ['type' => 'STRING', 'id' => 'PERSONAL_MOBILE', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_MOBILE')],
            ['type' => 'STRING', 'id' => 'PERSONAL_PAGER', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_PAGER')],
            ['type' => 'STRING', 'id' => 'PERSONAL_STREET', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_STREET')],
            ['type' => 'STRING', 'id' => 'PERSONAL_MAILBOX', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_MAILBOX')],
            ['type' => 'STRING', 'id' => 'PERSONAL_CITY', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_CITY')],
            ['type' => 'STRING', 'id' => 'PERSONAL_STATE', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_STATE')],
            ['type' => 'STRING', 'id' => 'PERSONAL_ZIP', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_ZIP')],
            ['type' => 'STRING', 'id' => 'PERSONAL_NOTES', 'name' => Loc::getMessage('REGISTER_FIELD_PERSONAL_NOTES')],
            ['type' => 'STRING', 'id' => 'WORK_COMPANY', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_COMPANY')],
            ['type' => 'STRING', 'id' => 'WORK_DEPARTMENT', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_DEPARTMENT')],
            ['type' => 'STRING', 'id' => 'WORK_POSITION', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_POSITION')],
            ['type' => 'STRING', 'id' => 'WORK_WWW', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_WWW')],
            ['type' => 'STRING', 'id' => 'WORK_PHONE', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_PHONE')],
            ['type' => 'STRING', 'id' => 'WORK_FAX', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_FAX')],
            ['type' => 'STRING', 'id' => 'WORK_PAGER', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_PAGER')],
            ['type' => 'STRING', 'id' => 'WORK_STREET', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_STREET')],
            ['type' => 'STRING', 'id' => 'WORK_MAILBOX', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_MAILBOX')],
            ['type' => 'STRING', 'id' => 'WORK_CITY', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_CITY')],
            ['type' => 'STRING', 'id' => 'WORK_STATE', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_STATE')],
            ['type' => 'STRING', 'id' => 'WORK_ZIP', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_ZIP')],
            ['type' => 'STRING', 'id' => 'WORK_PROFILE', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_PROFILE')],
            ['type' => 'STRING', 'id' => 'WORK_NOTES', 'name' => Loc::getMessage('REGISTER_FIELD_WORK_NOTES')],
        ];

        foreach($fields as $key => $field) {
            $fields[$key]['groupId'] = 'basic';
            $fields[$key]['groupName'] = Loc::getMessage('REGISTER_GROUP_BASIC');
        }

        $userFields = \Bitrix\Main\UserFieldTable::getList([
            "filter" => [
                'ENTITY_ID' => 'USER'
            ]
        ])->fetchAll();

        foreach($userFields as $userField) {
            $ids[] = $userField['ID'];
        }
        if(!empty($ids)) {
            $userFieldLangs = \Bitrix\Main\UserFieldLangTable::getList([
                'filter' => [
                    'USER_FIELD_ID' => $ids
                ]
            ])->fetchAll();
            foreach($userFieldLangs as $userFieldLang) {
                if(strlen($userFieldLang['EDIT_FORM_LABEL']) !== 0)
                    $userFieldLangResult[$userFieldLang['USER_FIELD_ID']] = $userFieldLang['EDIT_FORM_LABEL'];
            }

            foreach ($userFields as $userField) {
                $fields[] = [
                    'groupId' => 'user',
                    'groupName' => Loc::getMessage('REGISTER_GROUP_USER'),
                    'id' => $userField['FIELD_NAME'],
                    'name' => $userFieldLangResult[$userField['ID']] ?? $userField['FIELD_NAME'],
                    'intId' => $userField['ID'],
                    'type' => $userField['USER_TYPE_ID']
                ];
            }
        }

        return $fields;
    }

    public function getOrderFormFieldsAction()
    {
        if(Loader::includeModule('sale')) {
            $personTypes = \Bitrix\Sale\PersonType::getList([
                'select' => ['ID', 'NAME'],
                'filter' => [
                    'ACTIVE' => 'Y'
                ]
            ])->fetchAll();

            foreach ($personTypes as $personType) {
                $personTypeIds[] = $personType['ID'];
            }

            $properties = Property::getList([
                'select' => ['ID', 'PERSON_TYPE_ID', 'NAME', 'TYPE'],
                'filter' => [
                    'PERSON_TYPE_ID' => $personTypeIds ?? [],
                    '!TYPE' => ['DATE', 'FILE', 'ENUM', 'LOCATION', 'Y/N']
                ],
                'order' => [
                    'NAME' => 'ASC'
                ]
            ])->fetchAll();

            foreach ($properties as $key => $property) {
                foreach ($personTypes as $personType) {
                    if ($property['PERSON_TYPE_ID'] == $personType['ID']) {
                        $properties[$key]['PERSON_TYPE_NAME'] = $personType['NAME'];
                    }
                }
            }
        }
        return $properties ?? [];
    }

    public function getWebFormFieldsAction($webFormId): array
    {
        if(Loader::includeModule('form')) {
            $results = \CFormField::GetList($webFormId, 'ALL');
            while ($result = $results->Fetch()) {
                if ($result['TITLE'] != "")
                    $fields[] = [
                        'ID' => $result['ID'],
                        'FORM_ID' => $result['FORM_ID'],
                        'ACTIVE' => $result['ACTIVE'],
                        'TITLE' => $result['TITLE'],
                        'TYPE' => $result['TITLE_TYPE'],
                        'TITLE_TYPE' => $result['TITLE_TYPE'],
                        'SID' => $result['SID']
                    ];
            }
        }
        return $fields ?? [];
    }

    public function getWebFormFieldsByIdsAction($webFormIds): array
    {
        if(Loader::includeModule('form')) {
            $forms = (new RepositoryFormsTable())->getAll([
                "filter" => [
                    'formType.type_code' => 'webform'
                ]
            ])->fetchAll();
            foreach ($forms as $form) {
                $data = unserialize($form['form_data']);
                if (in_array($data['webFormId'], $webFormIds)) {
                    $results = \CFormField::GetList($data['webFormId'], 'ALL');
                    $questions = [];
                    $questionIds = [];
                    $answerMap = [];
                    while($result = $results->Fetch()) {
                        $questions[] = $result;
                        $questionIds[] = $result['ID'];
                    }
                    $answers = FormAnswerTable::getList([
                        'filter' => [
                            'FIELD_ID' => $questionIds
                        ]
                    ])->fetchAll();
                    foreach($answers as $answer) {
                        $answerMap[$answer['FIELD_ID']] = $answer['ID'];
                    }
                    foreach ($questions as $question) {
                        if (!empty($question['FIELD_TYPE'])) {
                            if(!empty($answerMap)) {
                                $fieldNames[] = 'form_' . $question['FIELD_TYPE'] . '_' . $answerMap[$question['ID']];
                                foreach($data['fields'] as &$field) {
                                    if($field['inputName'] == $question['ID']) {
                                        $field['inputName'] = $answerMap[$question['ID']];
                                    }
                                }
                            }
                            else {
                                $fieldNames[] = 'form_' . $question['FIELD_TYPE'] . '_' . $question['ID'];
                            }
                        } elseif (!empty($question['TITLE_TYPE'])) {
                            if(!empty($answerMap)) {
                                $fieldNames[] = 'form_' . $question['TITLE_TYPE'] . '_' . $answerMap[$question['ID']];
                                foreach($data['fields'] as &$field) {
                                    if($field['inputName'] == $question['ID']) {
                                        $field['inputName'] = $answerMap[$question['ID']];
                                    }
                                }
                            }
                            else {
                                $fieldNames[] = 'form_' . $question['TITLE_TYPE'] . '_' . $question['ID'];
                            }
                        } else {
                            $fieldNames[] = 'field_' . $question['SID'];
                        }
                    }
                    if(!empty($data['fields'])) {
                        foreach($data['fields'] as &$field) {
                            if(!empty($field['actions'])) {
                                foreach($field['actions'] as &$action) {
                                    if(!empty($action['outputs'])) {
                                        foreach($action['outputs'] as &$output) {
                                            if(!empty($output['outputName'])) {
                                                if(!empty($answerMap) && !empty($answerMap[$output['outputName']])) {
                                                    $output['outputName'] = $answerMap[$output['outputName']];
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                    $formData[] = [
                        'data' => $data,
                        'fields' => $fieldNames ?? []
                    ];
                }
            }
        }
        return $formData ?? [];
    }

    public function getFormDataByIdAction($formId): array
    {
        $response = (new RepositoryFormsTable())->getById($formId)->fetch();
        if (!empty($response)) {
            $result = [
                'id' => $response['id'],
                'active' => $response['active'],
                'priority' => $response['priority'],
                'formType' => $response['form_type'],
                'formName' => $response['form_name'],
                'address' => $response['address'],
                'data' => unserialize($response['form_data'])
            ];
        }
        return $result ?? [];
    }

    public function getFormDataByTypeAction($formType): array
    {
        $forms = (new RepositoryFormsTable())->getAll(['filter' => [
            'active' => true,
            'formType.type_code' => $formType
        ]])->fetchAll();
        if(!empty($forms)) {
            foreach($forms as $form) {
                $data[] = unserialize($form['form_data']);
            }
        }

        return $data ?? [];
    }

    public function getDaDataResultFieldsAction($actionName)
    {
        $actionName = explode(':', $actionName);
        $actionName = ucfirst($actionName[0]) . ucfirst($actionName[1]);
        $controllerName = "Skyweb24\DaData\DTO\DtoDaData" . $actionName;
        return (new $controllerName())->getFields();
    }

    public function jsCallAction($actionName, $params)
    {
        $actionName = explode(':', $actionName);
        $method = $actionName[1];
        if ($class = constant("Skyweb24\DaData\Enum\EnumDaDataClass::" . $actionName[0])) {

            $clientKey = Option::get($this->moduleId, "api_key");
            $secretKey = Option::get($this->moduleId, "secret_key");

            $profile = new $class($clientKey, $secretKey);
            $profile->init();
            $response = $profile->$method($params);
            $profile->close();

            if($response instanceof DtoDaDataError) {
                return false;
            }

            return Response::toArray($response);
        }

        return false;
    }

    public function getDaDataActionsByGroupAction(): array
    {
        return (new AggregatorDaDataActionsByGroup())->handle();
    }

    public function configureActions(): array
    {
        return [
            'jsCall' => [
                '-prefilters' => [
                    Authentication::class
                ]
            ],
            'getWebFormFieldsByIds' => [
                '-prefilters' => [
                    Authentication::class
                ]
            ],
            'getFormDataByType' => [
                '-prefilters' => [
                    Authentication::class
                ]
            ]
        ];
    }
}