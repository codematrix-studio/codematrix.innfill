<?php

namespace Skyweb24\DaData\Repository;

use Bitrix\Main\ORM\Data\AddResult;
use Bitrix\Main\ORM\Data\DeleteResult;
use Bitrix\Main\ORM\Data\UpdateResult;
use Bitrix\Main\ORM\Query\Result;
use Skyweb24\DaData\Model\FormsTable;

class RepositoryFormsTable {
    public function getAll(array $params): Result
    {
        return FormsTable::getList($params);
    }

    public function getById(int $id): Result
    {
        return FormsTable::getList([
            'select' => ['*', 'form_type' => 'formType.type_code'],
            'filter' => ['id' => $id]
        ]);
    }

    public function add(array $params): AddResult
    {
        return FormsTable::add($params);
    }

    public function update(int $id, array $params): UpdateResult
    {
        return FormsTable::update($id, $params);
    }

    public function delete(int $id): DeleteResult
    {
        return FormsTable::delete($id);
    }

    public function cleanCache(): void {
        FormsTable::getEntity()->cleanCache();
    }
}