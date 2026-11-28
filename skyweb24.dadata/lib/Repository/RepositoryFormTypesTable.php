<?php

namespace Skyweb24\DaData\Repository;

use Bitrix\Main\ORM\Data\AddResult;
use Bitrix\Main\ORM\Data\DeleteResult;
use Bitrix\Main\ORM\Data\UpdateResult;
use Bitrix\Main\ORM\Query\Result;
use Skyweb24\DaData\DTO\DtoFormType;
use Skyweb24\DaData\Model\FormTypesTable;

class RepositoryFormTypesTable {
    public function getAll(array $params): Result
    {
        return FormTypesTable::getList($params);
    }

    public function getByCode(string $code): DtoFormType
    {
        $result = FormTypesTable::getList(['filter' => [
            'type_code' => $code
        ]])->fetch();
        return new DtoFormType(
            $result['id'],
            $result['type_code']
        );
    }

    public function cleanCache(): void {
        FormTypesTable::getEntity()->cleanCache();
    }
}