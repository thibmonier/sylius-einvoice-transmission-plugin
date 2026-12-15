<?php

declare(strict_types=1);

namespace Tmonier\SyliusEinvoiceTransmissionPlugin\Journal;

use Doctrine\DBAL\Connection;

final readonly class DbalTransmissionPresence implements TransmissionPresenceInterface
{
    public function __construct(
        public Connection $connection,
    ) {
    }

    public function exists(): bool
    {
        // No effect yet: the query is not run.
        return false;
    }
}
