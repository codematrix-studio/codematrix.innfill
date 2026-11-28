<?php

namespace Skyweb24\DaData\DTO;

class DtoDaDataStats {
    public function __construct(
        public int $cleanUsed,
        public int $cleanRemaining,
        public int $companyUsed,
        public int $companyRemaining,
        public int $companySimilarUsed,
        public int $companySimilarRemaining,
        public int $mergingUsed,
        public int $mergingRemaining,
        public int $suggestionsUsed,
        public int $suggestionsRemaining
    )
    {
    }
}