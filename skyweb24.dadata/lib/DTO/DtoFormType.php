<?php

namespace Skyweb24\DaData\DTO;

class DtoFormType {
    public function __construct(
        public int $id,
        public string $code,
    )
    {
    }
}