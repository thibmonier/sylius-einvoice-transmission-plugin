<?php

declare(strict_types=1);

namespace Tmonier\SyliusEinvoiceTransmissionPlugin\Journal;

use Doctrine\DBAL\Connection;

final readonly class DbalTransmissionPresence implements TransmissionPresenceInterface
{
    public function __construct(
        private Connection $connection,
    ) {
    }

    public function exists(): bool
    {
        return false !== $this->connection->fetchOne('SELECT 1 FROM ' . DbalTransmissionJournal::TABLE . ' LIMIT 1');
    }
}
