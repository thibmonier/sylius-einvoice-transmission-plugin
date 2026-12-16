<?php

declare(strict_types=1);

namespace Tmonier\SyliusEinvoiceTransmissionPlugin\Health;

use Symfony\Component\Translation\TranslatableMessage;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Journal\TransmissionPresenceInterface;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Transmission\InvoiceTransmitterInterface;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Transmission\NullInvoiceTransmitter;
use Tmonier\SyliusPlatformHealthPlugin\Health\HealthCategory;
use Tmonier\SyliusPlatformHealthPlugin\Health\HealthCheckInterface;
use Tmonier\SyliusPlatformHealthPlugin\Health\HealthResult;

/**
 * Is a transmitter configured? Reads the configuration only: the null transmitter is a warning once an invoice is logged
 * (one existence query with LIMIT 1, no count). No action link: the plugin has no administration page.
 * Loaded only when the health plugin is installed: this class implements its interface.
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
        if (!$this->transmitter instanceof NullInvoiceTransmitter) {
            return HealthResult::ok(new TranslatableMessage('tmonier_einvoice.health.transmitter.configured'));
        }

        if (!$this->presence->exists()) {
            return HealthResult::ok(new TranslatableMessage('tmonier_einvoice.health.transmitter.idle'));
        }

        return HealthResult::warning(new TranslatableMessage('tmonier_einvoice.health.transmitter.not_configured'));
    }
}
