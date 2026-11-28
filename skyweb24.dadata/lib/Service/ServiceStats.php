<?php

namespace Skyweb24\DaData\Service;

use Skyweb24\DaData\Repository\DaData\RepositoryAccount;

class ServiceStats {
    private RepositoryAccount|null $repositoryAccount;

    public function __construct(
        private string $clientKey,
        private string $secretKey,
    )
    {
        $this->repositoryAccount = new RepositoryAccount($this->clientKey, $this->secretKey);
        $this->repositoryAccount->init();
    }

    public function __destruct()
    {
        if(isset($this->repositoryAccount)) {
            $this->repositoryAccount->close();
        }
    }

    public function getBalance(): \Skyweb24\DaData\DTO\DtoDaDataBalance|null
    {
        return $this->repositoryAccount->getBalance();
    }

    public function getStats(): \Skyweb24\DaData\DTO\DtoDaDataStats|array
    {
        return $this->repositoryAccount->getStats();
    }

    public function calculateProgressBarWidth($used, $remaining): float|int
    {
        $total = $used + $remaining;
        if($total === 0) {
            return 100;
        }
        return $used/$total*100;
    }

    public function getProgressBarClass(float $width): string
    {
        if ($width <= 33) return 'ui-progressbar-success';
        if ($width > 34 && $width < 67) return 'ui-progressbar-warning';
        if ($width >= 67) return 'ui-progressbar-danger';
        return '';
    }

}