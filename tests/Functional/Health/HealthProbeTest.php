<?php

declare(strict_types=1);

namespace Tests\Tmonier\SyliusEinvoiceTransmissionPlugin\Functional\Health;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Transmission\NullInvoiceTransmitter;
use Tmonier\SyliusPlatformHealthPlugin\Health\HealthCheckReport;
use Tmonier\SyliusPlatformHealthPlugin\Health\HealthCheckRunner;
use Tmonier\SyliusPlatformHealthPlugin\Health\HealthStatus;

/**
 * The probe as the health page runs it: through the runner of the health plugin, against the test application, which
 * keeps the default configuration (the null transmitter).
 */
final class HealthProbeTest extends KernelTestCase
{
    use TransmissionLogTestTrait;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->emptyTheLogInATransaction();
    }

    protected function tearDown(): void
    {
        $this->rollBackTheLog();
        parent::tearDown();
    }

    public function testTheTestApplicationKeepsTheNullTransmitter(): void
    {
        self::assertInstanceOf(NullInvoiceTransmitter::class, self::getContainer()->get('test.tmonier_einvoice.transmitter'));
    }

    public function testTheProbeIsOkWhenNothingIsLoggedYet(): void
    {
        self::assertSame(HealthStatus::Ok, $this->probeStatus());
    }

    public function testTheProbeWarnsWhenAnInvoiceIsLoggedWithoutTransmitter(): void
    {
        $this->logInvoices(1);

        self::assertSame(HealthStatus::Warning, $this->probeStatus());
    }

    private function probeStatus(): ?HealthStatus
    {
        $runner = self::getContainer()->get('tmonier_sylius_platform_health.runner');
        self::assertInstanceOf(HealthCheckRunner::class, $runner);

        foreach ($runner->run() as $report) {
            self::assertInstanceOf(HealthCheckReport::class, $report);
            if ('einvoice.transmitter' === $report->identifier) {
                return $report->result->status;
            }
        }

        return null;
    }
}
