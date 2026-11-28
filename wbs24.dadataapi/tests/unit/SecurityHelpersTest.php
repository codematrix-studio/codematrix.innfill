<?php
namespace Wbs24\Dadataapi;

class SecurityHelpersTest extends BitrixTestCase
{
    public function testSessionRateLimiterResetsAfterWindow(): void
    {
        $key = 'wbs24_dadataapi_test_rate_limit';
        unset($_SESSION[$key]);
        $limiter = new SessionRateLimiter();

        $this->assertTrue($limiter->allow($key, 2, 60, 100));
        $this->assertTrue($limiter->allow($key, 2, 60, 101));
        $this->assertFalse($limiter->allow($key, 2, 60, 102));
        $this->assertTrue($limiter->allow($key, 2, 60, 160));

        unset($_SESSION[$key]);
    }

    public function testJsonEncodingEscapesHtmlSensitiveCharacters(): void
    {
        $json = JsonResponse::encode(['value' => '<script>&\'"</script>']);

        $this->assertStringContainsString('\\u003Cscript\\u003E', $json);
        $this->assertStringContainsString('\\u0026', $json);
        $this->assertStringContainsString('\\u0027', $json);
        $this->assertStringContainsString('\\u0022', $json);
    }
}
