<?php
namespace Wbs24\Dadataapi;

class LookupEndpointTest extends BitrixTestCase
{
    private function createEndpoint(Curl $curl = null, Lang $lang = null, SessionRateLimiter $rateLimiter = null): LookupEndpoint
    {
        $curl = $curl ?? $this->createMock(Curl::class);
        $lang = $lang ?? $this->createMock(Lang::class);
        $rateLimiter = $rateLimiter ?? $this->createMock(SessionRateLimiter::class);

        return new LookupEndpoint($curl, $lang, $rateLimiter);
    }

    public function testAllowsGuestRequestWithValidSessid(): void
    {
        $curl = $this->createMock(Curl::class);
        $curl->expects($this->once())->method('getDataByInn')->with('7707083893')->willReturn('{"suggestions":[]}');

        $rateLimiter = $this->createMock(SessionRateLimiter::class);
        $rateLimiter->expects($this->once())->method('allow')->willReturn(true);
        $result = $this->createEndpoint($curl, null, $rateLimiter)->handleInn('POST', ['inn' => '7707083893'], true);

        $this->assertSame(404, $result['status']);
    }

    public function testValidatesRequestMethodSessidAndIdentifiers(): void
    {
        $endpoint = $this->createEndpoint();

        $this->assertSame(405, $endpoint->handleInn('GET', [], true)['status']);
        $this->assertSame(403, $endpoint->handleBic('POST', ['bic' => '044525225'], false)['status']);
        $this->assertSame(422, $endpoint->handleInn('POST', ['inn' => 'invalid'], true)['status']);
        $this->assertSame(422, $endpoint->handleBic('POST', ['bic' => '04452522'], true)['status']);
    }

    public function testMapsInnResponse(): void
    {
        $curl = $this->createMock(Curl::class);
        $curl->expects($this->once())->method('getDataByInn')->with('7707083893')->willReturn(json_encode([
            'suggestions' => [['data' => [
                'name' => ['full_with_opf' => 'ООО «Тест»'],
                'address' => ['value' => 'Москва'],
                'okpo' => '123',
                'ogrn' => '456',
                'okved' => '62.01',
                'fio' => ['surname' => 'Иванов', 'name' => 'Иван', 'patronymic' => 'Иванович'],
                'inn' => '7707083893',
            ]]],
        ]));
        $lang = $this->createMock(Lang::class);
        $lang->method('getLangPhrases')->willReturn(['UNDEFINED' => 'Не определено']);
        $rateLimiter = $this->createMock(SessionRateLimiter::class);
        $rateLimiter->method('allow')->willReturn(true);

        $result = $this->createEndpoint($curl, $lang, $rateLimiter)->handleInn('POST', ['inn' => '7707083893'], true);

        $this->assertSame(200, $result['status']);
        $this->assertSame('Иванов Иван Иванович', $result['data']['management']);
        $this->assertSame('7707083893', $result['data']['kpp']);
    }

    public function testMapsBicResponseAndAppliesRateLimit(): void
    {
        $curl = $this->createMock(Curl::class);
        $curl->method('getDataByBic')->willReturn(json_encode([
            'suggestions' => [['data' => [
                'name' => ['payment' => 'Банк «Тест»'],
                'correspondent_account' => '30101810000000000225',
            ]]],
        ]));
        $lang = $this->createMock(Lang::class);
        $lang->method('getLangPhrases')->willReturn(['UNDEFINED' => 'Не определено']);
        $rateLimiter = $this->createMock(SessionRateLimiter::class);
        $rateLimiter->method('allow')->willReturnOnConsecutiveCalls(true, false);
        $endpoint = $this->createEndpoint($curl, $lang, $rateLimiter);

        $success = $endpoint->handleBic('POST', ['bic' => '044525225'], true);
        $limited = $endpoint->handleBic('POST', ['bic' => '044525225'], true);

        $this->assertSame('Банк «Тест»', $success['data']['bank_name']);
        $this->assertSame('Не определено', $success['data']['kpp']);
        $this->assertSame(429, $limited['status']);
    }
}
