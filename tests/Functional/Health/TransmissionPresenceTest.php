<?php

declare(strict_types=1);

namespace Tests\Tmonier\SyliusEinvoiceTransmissionPlugin\Functional\Health;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Journal\DbalTransmissionPresence;

final class TransmissionPresenceTest extends KernelTestCase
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

    public function testAnEmptyLogHasNoLine(): void
    {
        self::assertFalse($this->presence()->exists());
    }

    public function testOneLineIsEnough(): void
    {
        $this->logInvoices(1);

        self::assertTrue($this->presence()->exists());
    }

    public function testSeveralLinesAnswerTheSame(): void
    {
        $this->logInvoices(3);

        self::assertTrue($this->presence()->exists());
    }

    private function presence(): DbalTransmissionPresence
    {
        return new DbalTransmissionPresence($this->connection());
    }
}
