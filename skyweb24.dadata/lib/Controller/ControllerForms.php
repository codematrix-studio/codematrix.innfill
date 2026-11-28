<?php

namespace Skyweb24\DaData\Controller;

use Bitrix\Main\Engine\Controller;
use Bitrix\Main\ORM\Data\DeleteResult;
use Bitrix\Main\ORM\Query\Result;
use Skyweb24\DaData\Repository\RepositoryFormsTable;

class ControllerForms extends Controller
{
    public function getForms(array $filter, array $sort, int $limit, int $offset): Result
    {
        if(isset($filter['active'])) {
            $filter['active'] = ($filter['active'] == 'Y') ? 1 : 0;
        }
        return (new RepositoryFormsTable())->getAll([
            'select' => ['*', 'form_type' => 'formType.type_code'],
            'filter' => $filter,
            'order' => [array_keys($sort)[0] => array_values($sort)[0]],
            'limit' => $limit,
            'offset' => $offset,
            'count_total' => true
        ]);
    }

    public function deleteAction(int $formId): DeleteResult
    {
        return (new RepositoryFormsTable())->delete($formId);
    }

    public function deleteById(array $formIds): DeleteResult|false
    {
        $repository = new RepositoryFormsTable();
        foreach($formIds as $formId) {
            $result = $repository->delete($formId);
        }
        return $result ?? false;
    }
}