<?php

declare(strict_types=1);

namespace Tests\Tmonier\SyliusEinvoiceTransmissionPlugin\Unit\Health;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\Translation\TranslatableMessage;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Health\TransmitterCheck;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Journal\TransmissionPresenceInterface;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Transmission\InvoiceTransmitterInterface;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Transmission\NullInvoiceTransmitter;
use Tmonier\SyliusPlatformHealthPlugin\Health\HealthCategory;
use Tmonier\SyliusPlatformHealthPlugin\Health\HealthCheckRunner;
use Tmonier\SyliusPlatformHealthPlugin\Health\HealthStatus;

final class TransmitterCheckTest extends TestCase
{
    /**
     * One row per row of the table of cases of US-305 (configuration only, no count): the message key follows the status.
     *
     * @return iterable<string, array{bool, bool, HealthStatus, string}>
     */
    public static function cases(): iterable
    {
        yield 'real transmitter, empty log' => [false, false, HealthStatus::Ok, 'tmonier_einvoice.health.transmitter.configured'];
        yield 'real transmitter, invoices logged' => [false, true, HealthStatus::Ok, 'tmonier_einvoice.health.transmitter.configured'];
        yield 'null transmitter, empty log (nothing to transmit yet)' => [true, false, HealthStatus::Ok, 'tmonier_einvoice.health.transmitter.idle'];
        yield 'null transmitter, one invoice logged' => [true, true, HealthStatus::Warning, 'tmonier_einvoice.health.transmitter.not_configured'];
    }

    #[DataProvider('cases')]
    public function testTheStatusFollowsTheTransmitterAndTheLog(bool $null, bool $logged, HealthStatus $expected, string $message): void
    {
        $result = $this->check($null, $logged)->run();

        self::assertSame($expected, $result->status);
        self::assertInstanceOf(TranslatableMessage::class, $result->summary);
        self::assertSame($message, $result->summary->getMessage());
    }

    public function testTheSummaryGivesNoParameterAtAll(): void
    {
        $summary = $this->check(true, true)->run()->summary;

        self::assertInstanceOf(TranslatableMessage::class, $summary);
        self::assertSame([], $summary->getParameters());
    }

    public function testTheLogIsNotReadWhenARealTransmitterIsConfigured(): void
    {
        $presence = $this->createMock(TransmissionPresenceInterface::class);
        $presence->expects(self::never())->method('exists');

        (new TransmitterCheck($this->createStub(InvoiceTransmitterInterface::class), $presence))->run();
    }

    public function testTheLogIsReadOnceWhenNoTransmitterIsConfigured(): void
    {
        $presence = $this->createMock(TransmissionPresenceInterface::class);
        $presence->expects(self::once())->method('exists')->willReturn(false);

        (new TransmitterCheck(new NullInvoiceTransmitter(), $presence))->run();
    }

    public function testTheProbeBelongsToThePluginsCategoryWithAFixedIdentifier(): void
    {
        $check = $this->check(true, false);

        self::assertSame('einvoice.transmitter', $check->identifier());
        self::assertSame(HealthCategory::Plugins, $check->category());
    }

    public function testAFailingQueryMakesTheProbeUnknownWithoutTheCause(): void
    {
        $presence = $this->createStub(TransmissionPresenceInterface::class);
        $presence->method('exists')->willThrowException(new \RuntimeException('Connection refused to db.internal:3306'));

        $reports = (new HealthCheckRunner([new TransmitterCheck(new NullInvoiceTransmitter(), $presence)], new NullLogger()))->run();

        self::assertSame(HealthStatus::Unknown, $reports[0]->result->status);
    }

    private function check(bool $null, bool $logged): TransmitterCheck
    {
        $presence = $this->createStub(TransmissionPresenceInterface::class);
        $presence->method('exists')->willReturn($logged);

        return new TransmitterCheck($null ? new NullInvoiceTransmitter() : $this->createStub(InvoiceTransmitterInterface::class), $presence);
    }
}
