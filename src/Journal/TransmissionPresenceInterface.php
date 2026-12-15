<?php

declare(strict_types=1);

namespace Tmonier\SyliusEinvoiceTransmissionPlugin\Journal;

/** Read-only question on the log of the sends: is there at least one line? */
interface TransmissionPresenceInterface
{
    public function exists(): bool;
}
