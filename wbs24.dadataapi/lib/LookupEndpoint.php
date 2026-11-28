<?php
namespace Wbs24\Dadataapi;

class LookupEndpoint
{
    private const RATE_LIMIT = 10;
    private const RATE_LIMIT_WINDOW = 60;

    private $curl;
    private $lang;
    private $rateLimiter;

    public function __construct(Curl $curl, Lang $lang, SessionRateLimiter $rateLimiter)
    {
        $this->curl = $curl;
        $this->lang = $lang;
        $this->rateLimiter = $rateLimiter;
    }

    public function handleInn(string $method, array $post, bool $isSessidValid): array
    {
        $error = $this->validateRequest($method, $post, 'inn', '/^\\d{10}$|^\\d{12}$/', $isSessidValid);
        if ($error !== null) {
            return $error;
        }
        if (!$this->rateLimiter->allow('wbs24_dadataapi_inn_requests', self::RATE_LIMIT, self::RATE_LIMIT_WINDOW)) {
            return $this->error('Too many requests', 429);
        }

        $responseData = json_decode($this->curl->getDataByInn($post['inn']), true);
        $suggestion = $responseData['suggestions'][0]['data'] ?? null;
        if (!is_array($suggestion)) {
            return $this->error('Data not found', 404);
        }

        $phrases = $this->lang->getLangPhrases();
        $undefined = $phrases['UNDEFINED'];
        $fio = $suggestion['fio'] ?? [];
        $management = trim(implode(' ', array_filter([$fio['surname'] ?? '', $fio['name'] ?? '', $fio['patronymic'] ?? ''])));

        return $this->success([
            'company_name' => $suggestion['name']['full_with_opf'] ?? $undefined,
            'address' => $suggestion['address']['value'] ?? $undefined,
            'okpo' => $suggestion['okpo'] ?? $undefined,
            'ogrn' => $suggestion['ogrn'] ?? $undefined,
            'okved' => $suggestion['okved'] ?? $undefined,
            'management' => $management ?: $undefined,
            'kpp' => $suggestion['kpp'] ?? $suggestion['inn'] ?? $undefined,
        ]);
    }

    public function handleBic(string $method, array $post, bool $isSessidValid): array
    {
        $error = $this->validateRequest($method, $post, 'bic', '/^\\d{9}$/', $isSessidValid);
        if ($error !== null) {
            return $error;
        }
        if (!$this->rateLimiter->allow('wbs24_dadataapi_bic_requests', self::RATE_LIMIT, self::RATE_LIMIT_WINDOW)) {
            return $this->error('Too many requests', 429);
        }

        $responseData = json_decode($this->curl->getDataByBic($post['bic']), true);
        $suggestion = $responseData['suggestions'][0]['data'] ?? null;
        if (!is_array($suggestion)) {
            return $this->error('Data not found', 404);
        }

        $undefined = $this->lang->getLangPhrases()['UNDEFINED'];
        return $this->success([
            'bank_name' => $suggestion['name']['payment'] ?? $undefined,
            'correspondent_account' => $suggestion['correspondent_account'] ?? $undefined,
            'kpp' => $suggestion['kpp'] ?? $undefined,
        ]);
    }

    private function validateRequest(string $method, array $post, string $field, string $pattern, bool $isSessidValid): ?array
    {
        if ($method !== 'POST') return $this->error('Method not allowed', 405);
        if (!$isSessidValid) return $this->error('Invalid session', 403);
        if (!isset($post[$field]) || !is_string($post[$field]) || !preg_match($pattern, $post[$field])) {
            return $this->error('Invalid '.strtoupper($field), 422);
        }
        return null;
    }

    private function success(array $data): array
    {
        return ['status' => 200, 'data' => $data];
    }

    private function error(string $message, int $status): array
    {
        return ['status' => $status, 'data' => ['error' => $message]];
    }
}
