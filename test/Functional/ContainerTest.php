<?php

declare(strict_types=1);

namespace ApiTest\Functional;

use Dot\Mail\Service\MailServiceInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Log\LoggerInterface;

/**
 * Services that packages no longer register on their own, and that the application must register.
 */
class ContainerTest extends AbstractFunctionalTest
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function testErrorLoggerIsAPsr3Logger(): void
    {
        $this->assertInstanceOf(LoggerInterface::class, $this->getContainer()->get('dot-log.default_logger'));
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function testDefaultMailServiceIsRegistered(): void
    {
        $this->assertInstanceOf(
            MailServiceInterface::class,
            $this->getContainer()->get('dot-mail.service.default')
        );
    }
}
