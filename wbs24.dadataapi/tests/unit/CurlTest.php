<?php
namespace Wbs24\Dadataapi;

use Wbs24\Dadataapi\Wrappers\Curl as CurlWrapper;
use Wbs24\Dadataapi\Wrappers\Option;

class CurlTest extends BitrixTestCase
{
    public function testSendsInnRequestThroughWrappers(): void
    {
        $option = $this->createMock(Option::class);
        $option->expects($this->once())
            ->method('get')
            ->with('wbs24.dadataapi', 'token')
            ->willReturn('secret-token');
        $curl = $this->createMock(CurlWrapper::class);
        $curl->expects($this->once())
            ->method('init')
            ->with('https://suggestions.dadata.ru/suggestions/api/4_1/rs/findById/party')
            ->willReturn('handle');
        $options = [];
        $curl->expects($this->exactly(4))
            ->method('setOpt')
            ->willReturnCallback(function ($handle, $option, $value) use (&$options) {
                $this->assertSame('handle', $handle);
                $options[$option] = $value;
                return true;
            });
        $curl->expects($this->once())->method('exec')->with('handle')->willReturn('{"suggestions":[]}');
        $curl->expects($this->once())->method('close')->with('handle');

        $response = (new Curl(['Option' => $option, 'Curl' => $curl]))->getDataByInn('7707083893');

        $this->assertSame('{"suggestions":[]}', $response);
        $this->assertTrue($options[CURLOPT_RETURNTRANSFER]);
        $this->assertSame(['query' => '7707083893'], json_decode($options[CURLOPT_POSTFIELDS], true));
        $this->assertContains('Authorization: Token secret-token', $options[CURLOPT_HTTPHEADER]);
    }

    public function testSendsBicRequestToBankEndpoint(): void
    {
        $option = $this->createMock(Option::class);
        $option->method('get')->willReturn('token');
        $curl = $this->createMock(CurlWrapper::class);
        $curl->expects($this->once())
            ->method('init')
            ->with('https://suggestions.dadata.ru/suggestions/api/4_1/rs/findById/bank')
            ->willReturn('handle');
        $curl->method('setOpt')->willReturn(true);
        $curl->method('exec')->willReturn('{}');

        $response = (new Curl(['Option' => $option, 'Curl' => $curl]))->getDataByBic('044525225');

        $this->assertSame('{}', $response);
    }
}
