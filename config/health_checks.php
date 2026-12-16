<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Tmonier\SyliusEinvoiceTransmissionPlugin\Health\TransmitterCheck;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Journal\DbalTransmissionPresence;
use Tmonier\SyliusEinvoiceTransmissionPlugin\Journal\TransmissionPresenceInterface;

/*
 * The probe of the plugin, apart from its other services: the extension loads this file only when the health plugin
 * is installed. The autoconfiguration of the health plugin gives it its tag, never tag it by hand.
 */
return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set(DbalTransmissionPresence::class)->args([service('doctrine.dbal.default_connection')]);
    $services->alias(TransmissionPresenceInterface::class, DbalTransmissionPresence::class);
    $services
        ->set('tmonier_einvoice.health.transmitter', TransmitterCheck::class)
        ->args([service('tmonier_einvoice.transmitter'), service(TransmissionPresenceInterface::class)])
        ->autoconfigure()
    ;
};
