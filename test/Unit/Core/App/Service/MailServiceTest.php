<?php

declare(strict_types=1);

namespace ApiTest\Unit\Core\App\Service;

use Core\App\Message;
use Core\App\Service\MailService;
use Core\User\Entity\User;
use Core\User\Entity\UserDetail;
use Dot\Mail\Email;
use Dot\Mail\Exception\MailException;
use Dot\Mail\Options\MailOptions;
use Dot\Mail\Service\LogServiceInterface;
use Dot\Mail\Service\MailService as DotMailService;
use PHPUnit\Framework\TestCase;
use Psr\Log\AbstractLogger;
use Psr\Log\LogLevel;
use Stringable;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\RawMessage;

use function sprintf;

/**
 * A failed send is logged through the PSR-3 logger and reported as a MailException.
 */
class MailServiceTest extends TestCase
{
    private const string EMAIL = 'user@example.com';

    public function testSendWelcomeMailLogsTheErrorAndThrowsMailExceptionWhenTheTransportFails(): void
    {
        $logger = new class extends AbstractLogger {
            /** @var list<array{level: mixed, message: string}> */
            public array $records = [];

            /**
             * @param array<mixed> $context
             */
            public function log(mixed $level, string|Stringable $message, array $context = []): void
            {
                $this->records[] = ['level' => $level, 'message' => (string) $message];
            }
        };

        $subject = new MailService(
            $this->createFailingMailService(),
            $logger,
            ['application' => ['name' => 'Dotkernel API']],
        );

        try {
            $subject->sendWelcomeMail($this->createUser(), 'Welcome');
            $this->fail('MailService::sendWelcomeMail() did not throw a MailException.');
        } catch (MailException $exception) {
            $this->assertSame(sprintf(Message::MAIL_NOT_SENT_TO, self::EMAIL), $exception->getMessage());
        }

        $this->assertCount(1, $logger->records);
        $this->assertSame(LogLevel::ERROR, $logger->records[0]['level']);
        $this->assertStringContainsString('Connection refused', $logger->records[0]['message']);
    }

    private function createFailingMailService(): DotMailService
    {
        $transport = new class implements TransportInterface {
            public function send(RawMessage $message, ?Envelope $envelope = null): ?SentMessage
            {
                throw new TransportException('Connection refused');
            }

            public function __toString(): string
            {
                return 'failing://';
            }
        };

        return new DotMailService(
            $this->createStub(LogServiceInterface::class),
            new Email(),
            $transport,
            new MailOptions(),
        );
    }

    private function createUser(): User
    {
        $detail = (new UserDetail())
            ->setEmail(self::EMAIL)
            ->setFirstName('Test')
            ->setLastName('User');

        $user = new User();
        $user->setDetail($detail);
        $detail->setUser($user);

        return $user;
    }
}
