<?php

namespace Skyweb24\DaData\DTO;

class DtoDaDataAddressSuggest
{
    /** @source https://dadata.ru/api/suggest/address/#response */
    public function __construct(
        public string|null $value = null,
        public string|null $unrestrictedValue = null,
        public string|null $postalCode = null,
        public string|null $country = null,
        public string|null $countryIsoCode = null,
        public string|null $federalDistrict = null,

        public string|null $regionFiasId = null,
        public string|null $regionKladrId = null,
        public string|null $regionIsoCode = null,
        public string|null $regionWithType = null,
        public string|null $regionType = null,
        public string|null $regionTypeFull = null,
        public string|null $region = null,

        public string|null $areaFiasId = null,
        public string|null $areaKladrId = null,
        public string|null $areaWithType = null,
        public string|null $areaType = null,
        public string|null $areaTypeFull = null,
        public string|null $area = null,

        public string|null $subAreaFiasId = null,
        public string|null $subAreaKladrId = null,
        public string|null $subAreaWithType = null,
        public string|null $subAreaType = null,
        public string|null $subAreaTypeFull = null,
        public string|null $subArea = null,

        public string|null $cityFiasId = null,
        public string|null $cityKladrId = null,
        public string|null $cityWithType = null,
        public string|null $cityType = null,
        public string|null $cityTypeFull = null,
        public string|null $city = null,

        public string|null $cityDistrictFiasId = null,
        public string|null $cityDistrictWithType = null,
        public string|null $cityDistrictType = null,
        public string|null $cityDistrictTypeFull = null,
        public string|null $cityDistrict = null,

        public string|null $settlementFiasId = null,
        public string|null $settlementKladrId = null,
        public string|null $settlementWithType = null,
        public string|null $settlementType = null,
        public string|null $settlementTypeFull = null,
        public string|null $settlement = null,

        public string|null $streetFiasId = null,
        public string|null $streetKladrId = null,
        public string|null $streetWithType = null,
        public string|null $streetType = null,
        public string|null $streetTypeFull = null,
        public string|null $street = null,

        public string|null $steadFiasId = null,
        public string|null $steadKladrId = null,
        public string|null $steadType = null,
        public string|null $steadTypeFull = null,
        public string|null $stead = null,

        public string|null $houseFiasId = null,
        public string|null $houseKladrId = null,
        public string|null $houseType = null,
        public string|null $houseTypeFull = null,
        public string|null $house = null,

        public string|null $blockType = null,
        public string|null $blockTypeFull = null,
        public string|null $block = null,

        public string|null $flatFiasId = null,
        public string|null $flatType = null,
        public string|null $flatTypeFull = null,
        public string|null $flat = null,

        public string|null $roomFiasId = null,
        public string|null $roomType = null,
        public string|null $roomTypeFull = null,
        public string|null $room = null,

        public string|null $postalBox = null,
        public string|null $fiasId = null,
        public string|null $fiasLevel = null,
        public string|null $kladrId = null,
        public string|null $geonameId = null,
        public string|null $capitalMarker = null,
        public string|null $okato = null,
        public string|null $oktmo = null,
        public string|null $taxOffice = null,
        public string|null $taxOfficeLegal = null,
        public array|null $historyValues = null,

        public string|null $geoLat = null,
        public string|null $geoLon = null,
        public string|null $qcGeo = null,
        public string|null $fiasActualityState = null,
        public string|null $cityArea = null,

        public string|null $beltwayHit = null,
        public string|null $beltwayDistance = null,

        public string|null $steadCadnum = null,
        public string|null $houseCadnum = null,
        public string|null $flatCadnum = null,
        public string|null $roomCadnum = null,
        public string|null $flatArea = null,
        public string|null $squareMeterPrice = null,
        public string|null $flatPrice = null,
        public string|null $timezone = null,
        public array|null $metro = null,

        public string|null $qcComplete = null,
        public string|null $qcHouse = null,
        public string|null $qc = null,
        public string|null $source = null,
        public string|null $unparsedParts = null,
    )
    {
    }

    public function getParams(): array
    {
        return [
            ['id' => 'query', 'type' => 'string', 'required' => true, 'label' => 'Текст запроса'],
            ['id' => 'count', 'type' => 'number', 'required' => false, 'label' => 'Количество результатов, по умолчанию — 10, максимум — 20'],
            ['id' => 'language', 'type' => 'string', 'required' => false, 'label' => 'На каком языке вернуть результат, по умолчанию — русский'],
            ['id' => 'division', 'type' => 'string', 'required' => false, 'label' => 'Административное либо муниципальное деление, по умолчанию — административное'],
            ['id' => 'locations', 'type' => 'array', 'required' => false, 'label' => 'Ограничение по родителю'],
            ['id' => 'locations_geo', 'type' => 'array', 'required' => false, 'label' => 'Ограничение по радиусу окружности'],
            ['id' => 'locations_boost', 'type' => 'array', 'required' => false, 'label' => 'Приоритет города при ранжировании'],
            ['id' => 'from_bound', 'type' => 'array', 'required' => false, 'label' => 'Гранулярные подсказки'],
            ['id' => 'to_bound', 'type' => 'array', 'required' => false, 'label' => 'Гранулярные подсказки'],
        ];
    }

    public function getFields(): array
    {
        return [
            'value' => 'Адрес одной строкой (как показывается в списке подсказок)',
            'unrestrictedValue' => 'Адрес одной строкой (полный, с индексом)',
            'postalCode' => 'Индекс',
            'country' => 'Страна',
            'countryIsoCode' => 'ISO-код страны (двухсимвольный)',
            'federalDistrict' => 'Федеральный округ',

            'regionFiasId' => 'ФИАС-код региона',
            'regionKladrId' => 'КЛАДР-код региона',
            'regionIsoCode' => 'ISO-код региона',
            'regionWithType' => 'Регион с типом',
            'regionType' => 'Тип региона (сокращенный)',
            'regionTypeFull' => 'Тип региона',
            'region' => 'Регион',

            'areaFiasId' => 'ФИАС-код района в регионе',
            'areaKladrId' => 'КЛАДР-код района в регионе',
            'areaWithType' => 'Район в регионе с типом',
            'areaType' => 'Тип района в регионе (сокращенный)',
            'areaTypeFull' => 'Тип района в регионе',
            'area' => 'Район в регионе',

            'subAreaFiasId' => 'ФИАС-код мун. поселения',
            'subAreaKladrId' => 'КЛАДР-код мун. поселения',
            'subAreaWithType' => 'Мун. поселение с типом',
            'subAreaType' => 'Тип мун. поселения (сокращенный)',
            'subAreaTypeFull' => 'Тип мун. поселения',
            'subArea' => 'Мун. поселение',

            'cityFiasId' => 'ФИАС-код города',
            'cityKladrId' => 'КЛАДР-код города',
            'cityWithType' => 'Город с типом',
            'cityType' => 'Тип города (сокращенный)',
            'cityTypeFull' => 'Тип города',
            'city' => 'Город',

            'cityDistrictFiasId' => 'ФИАС-код адм. района города',
            'cityDistrictWithType' => 'Адм. район города с типом',
            'cityDistrictType' => 'Тип адм. района города (сокращенный)',
            'cityDistrictTypeFull' => 'Тип адм. района города',
            'cityDistrict' => 'Адм. район города',

            'settlementFiasId' => 'ФИАС-код нас. пункта',
            'settlementKladrId' => 'КЛАДР-код нас. пункта',
            'settlementWithType' => 'Населенный пункт с типом',
            'settlementType' => 'Тип населенного пункта (сокращенный)',
            'settlementTypeFull' => 'Тип населенного пункта',
            'settlement' => 'Населенный пункт',

            'streetFiasId' => 'ФИАС-код улицы',
            'streetKladrId' => 'КЛАДР-код улицы',
            'streetWithType' => 'Улица с типом',
            'streetType' => 'Тип улицы (сокращенный)',
            'streetTypeFull' => 'Тип улицы',
            'street' => 'Улица',

            'steadFiasId' => 'ФИАС-код земельного участка',
            'steadKladrId' => 'КЛАДР-код земельного участка',
            'steadType' => '= уч',
            'steadTypeFull' => '= участок',
            'stead' => 'Номер земельного участка',

            'houseFiasId' => 'ФИАС-код дома',
            'houseKladrId' => 'КЛАДР-код дома',
            'houseType' => 'Тип дома (сокращенный)',
            'houseTypeFull' => 'Тип дома',
            'house' => 'Дом',

            'blockType' => 'Тип корпуса/строения (сокращенный)',
            'blockTypeFull' => 'Тип корпуса/строения',
            'block' => 'Корпус/строение',

            'flatFiasId' => 'ФИАС-код квартиры',
            'flatType' => 'Тип квартиры (сокращенный)',
            'flatTypeFull' => 'Тип квартиры',
            'flat' => 'Квартира',

            'roomFiasId' => 'ФИАС-код комнаты',
            'roomType' => 'Тип комнаты (сокращенный)',
            'roomTypeFull' => 'Тип комнаты',
            'room' => 'Комната',

            'postalBox' => 'Абонентский ящик',
            'fiasId' => 'ФИАС/ГАР, OpenStreetMap ID, GeoNames ID',
            'fiasLevel' => 'Уровень детализации, до которого адрес найден в ФИАС (ГАР)',
            'kladrId' => 'КЛАДР-код',
            'geonameId' => 'Идентификатор объекта в базе GeoNames',
            'capitalMarker' => 'Признак центра района или региона',
            'okato' => 'Код ОКАТО',
            'oktmo' => 'Код ОКТМО',
            'taxOffice' => 'Код ИФНС для физических лиц',
            'taxOfficeLegal' => 'Код ИФНС для организаций',
            'taxHistoryValues' => 'Список исторических названий объекта нижнего уровня',

            'geoLat' => 'Координаты: широта',
            'geoLon' => 'Координаты: долгота',
            'qcGeo' => 'Код точности координат',
            'fiasActualityState' => 'Признак актуальности адреса в ФИАС',
            'cityArea' => 'Административный округ (только для Москвы)',

            'beltwayHit' => 'Внутри кольцевой?',
            'beltwayDistance' => 'Расстояние от кольцевой в километрах',

            'steadCadnum' => 'Кадастровый номер земельного участка',
            'houseCadnum' => 'Кадастровый номер дома',
            'flatCadnum' => 'Кадастровый номер квартиры',
            'roomCadnum' => 'Кадастровый номер комнаты',
            'flatArea' => 'Площадь квартиры',
            'squareMeterPrice' => 'Рыночная стоимость м2',
            'flatPrice' => 'Рыночная стоимость квартиры',
            'timezone' => 'Часовой пояс',
            'metro' => 'Список ближайших станций метро (до трёх штук)'
        ];
    }
}