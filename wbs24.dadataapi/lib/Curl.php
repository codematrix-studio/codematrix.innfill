<?php
namespace Wbs24\Dadataapi;

class Curl
{
    private const PARTY_URL = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs/findById/party';
    private const BANK_URL = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs/findById/bank';

    private $wrappers;

    public function __construct(array $objects = [])
    {
        $this->wrappers = new Wrappers($objects);
    }

    public function getDataByInn($inn)
    {
        return $this->request(self::PARTY_URL, $inn);
    }

    public function getDataByBic($bic)
    {
        return $this->request(self::BANK_URL, $bic);
    }

    /** Выполняет запрос к DaData через обёртку над нативными cURL-функциями. */
    private function request(string $url, string $query)
    {
        $token = $this->wrappers->Option->get('wbs24.dadataapi', 'token');
        $data = json_encode(['query' => $query]);
        $handle = $this->wrappers->Curl->init($url);

        $this->wrappers->Curl->setOpt($handle, CURLOPT_RETURNTRANSFER, true);
        $this->wrappers->Curl->setOpt($handle, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Token '.$token,
        ]);
        $this->wrappers->Curl->setOpt($handle, CURLOPT_POST, true);
        $this->wrappers->Curl->setOpt($handle, CURLOPT_POSTFIELDS, $data);

        $response = $this->wrappers->Curl->exec($handle);
        $this->wrappers->Curl->close($handle);

        return $response;
    }
}
