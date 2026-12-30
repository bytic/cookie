<?php

namespace Nip\Cookie\Tests;

use Bytic\Cookie\CookieJar;
use Nip\Cookie\Cookie;
use Symfony\Component\HttpFoundation\Cookie as SymfonyCookie;

/**
 * Class CookieJarTest
 */
class CookieJarTest extends AbstractTest
{
    /**
     * @var string|null
     */
    protected $serverName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->serverName = $_SERVER['SERVER_NAME'] ?? null;
    }

    protected function tearDown(): void
    {
        unset($_SERVER['SERVER_NAME']);
        if ($this->serverName !== null) {
            $_SERVER['SERVER_NAME'] = $this->serverName;
        }
        parent::tearDown();
    }

    public function test_make_uses_server_name_as_domain()
    {
        $_SERVER['SERVER_NAME'] = 'example.com';
        $cookie = (new CookieJar())->make('name', 'value');

        self::assertInstanceOf(SymfonyCookie::class, $cookie);
        self::assertInstanceOf(Cookie::class, $cookie);
        self::assertSame('name', $cookie->getName());
        self::assertSame('value', $cookie->getValue());
        self::assertSame('example.com', $cookie->getDomain());
        self::assertSame('/', $cookie->getPath());
        self::assertSame('lax', $cookie->getSameSite());
        self::assertGreaterThan(time(), $cookie->getExpiresTime());
    }

    public function test_make_without_server_name()
    {
        unset($_SERVER['SERVER_NAME']);
        $cookie = (new CookieJar())->make('name', 'value');

        self::assertNull($cookie->getDomain());
    }

    public function test_setters_change_the_cookie()
    {
        $cookie = new Cookie('name', 'value');
        $cookie->setName('other')->setValue('changed')->setDomain('example.com')->setPath('/admin')
            ->setExpire(100)->setSecured(true);

        self::assertSame('other', $cookie->getName());
        self::assertSame('changed', $cookie->getValue());
        self::assertSame('example.com', $cookie->getDomain());
        self::assertSame('/admin', $cookie->getPath());
        self::assertSame(100, $cookie->getExpire());
        self::assertTrue($cookie->isSecure());
        self::assertTrue($cookie->isExpired());
    }
}
