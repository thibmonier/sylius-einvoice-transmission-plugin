<?php

declare(strict_types=1);

namespace Tmonier\SyliusEinvoiceTransmissionPlugin\Health;

use Symfony\Component\Translation\TranslatableMessage;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Journal\TransmissionPresenceInterface;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Transmission\InvoiceTransmitterInterface;
use Tmonier\SyliusPlatformHealthPlugin\Health\HealthCategory;
use Tmonier\SyliusPlatformHealthPlugin\Health\HealthCheckInterface;
use Tmonier\SyliusPlatformHealthPlugin\Health\HealthResult;

/**
 * Is a transmitter configured? Loaded only when the health plugin is installed: this class implements its interface.
 */
final readonly class TransmitterCheck implements HealthCheckInterface
{
    public function __construct(
        private InvoiceTransmitterInterface $transmitter,
        private TransmissionPresenceInterface $presence,
    ) {
    }

    public function identifier(): string
    {
        return 'einvoice.transmitter';
    }

    public function category(): HealthCategory
    {
        return HealthCategory::Plugins;
    }

    public function run(): HealthResult
    {
        // No effect yet: the transmitter and the log are only read for their identity, nothing is decided.
        return HealthResult::ok(new TranslatableMessage('tmonier_einvoice.health.transmitter.pending', [
            '%transmitter%' => $this->transmitter::class,
            '%presence%' => $this->presence::class,
        ]));
    }
}
