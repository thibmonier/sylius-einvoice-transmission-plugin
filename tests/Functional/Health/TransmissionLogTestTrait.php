<?php

declare(strict_types=1);

namespace Tests\Tmonier\SyliusEinvoiceTransmissionPlugin\Functional\Health;

use Doctrine\DBAL\Connection;

/**
 * Lines of the log written with plain SQL, in a transaction rolled back after each test. The primary key is the invoice
 * id, given here: no identity or sequence is involved, so the same statements run on MySQL, MariaDB and PostgreSQL.
 */
trait TransmissionLogTestTrait
{
    private function connection(): Connection
    {
        $connection = self::getContainer()->get('database_connection');
        self::assertInstanceOf(Connection::class, $connection);

        return $connection;
    }

    private function emptyTheLogInATransaction(): void
    {
        $this->connection()->beginTransaction();
        $this->connection()->executeStatement('DELETE FROM tmonier_einvoice_transmission');
    }

    private function rollBackTheLog(): void
    {
        while ($this->connection()->isTransactionActive()) {
            $this->connection()->rollBack();
        }
    }

    private function logInvoices(int $times): void
    {
        for ($i = 1; $i <= $times; ++$i) {
            $this->connection()->executeStatement(
                'INSERT INTO tmonier_einvoice_transmission (invoice_id, invoice_number, status, message, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?)',
                ['health-' . $i, 'FA-2026-' . $i, 'not_transmitted', null, '2026-12-15 10:00:00', '2026-12-15 10:00:00'],
            );
        }
    }
}
