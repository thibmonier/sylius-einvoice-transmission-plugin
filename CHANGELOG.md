# Changelog

All notable changes to this project are documented in this file.
The format is based on [Keep a Changelog](https://keepachangelog.com/).

## [Unreleased]

## [0.3.0] - 2026-12-17

### Added
- Health probe `einvoice.transmitter` for the [platform health plugin](https://github.com/thibmonier/sylius-platform-health-plugin): `ok` with a real transmitter or with the null transmitter and an empty log, `warning` with the null transmitter and at least one invoice logged. Configuration only, one `LIMIT 1` existence query, no migration, no index. The health plugin is only suggested (`suggest`), never required: the probe is loaded only when it is installed.

## [0.2.0] - 2026-10-24

### Added
- Relaunch of a send in error: `RelaunchTransmissionHandler`, `InvoiceDocumentProviderInterface` (option `document_provider`) and `TransmissionNotRelaunchable`.
- `TransmissionJournalInterface::reopen()` (one conditional update, same line, only for the status `error`). A custom journal has to implement it.

### Fixed
- The log table gets the collation of the Sylius tables (utf8mb4_unicode_ci) on MySQL and MariaDB, so that the invoice identifier can be compared with the Invoicing plugin table (it failed with "Illegal mix of collations" on MySQL 8).

### Changed
- `InvoiceTransmissionHandler::deliver()` is public (the sending part of `handle()`, without the claim of the invoice).

## [0.1.0] - 2026-10-24

### Added
- `InvoiceTransmitterInterface` port, `InvoiceDocument` and `TransmissionResult`.
- Log of the sends (`tmonier_einvoice_transmission`, one line per invoice) with the minimal statuses `deposited`, `rejected`, `error` and `not_transmitted`, extensible with `additional_statuses`.
- Idempotent listener of `tmonier_facturx.invoice_generated`: a failing adapter or an unknown status is logged as `error` and never breaks the generation of the invoice.
- `NullInvoiceTransmitter` (default) and `RecordingInvoiceTransmitter` test double.

[Unreleased]: https://github.com/thibmonier/sylius-einvoice-transmission-plugin/compare/v0.3.0...HEAD
[0.3.0]: https://github.com/thibmonier/sylius-einvoice-transmission-plugin/compare/v0.2.0...v0.3.0
[0.2.0]: https://github.com/thibmonier/sylius-einvoice-transmission-plugin/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/thibmonier/sylius-einvoice-transmission-plugin/releases/tag/v0.1.0
