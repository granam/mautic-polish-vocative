<?php
namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use MauticPlugin\GranamPolishVocativeBundle\Core\DependencyInjection\VocativeServices;
use MauticPlugin\GranamPolishVocativeBundle\PolishLanguage;

// Without this file Mautic makes a service of every class of the plugin, even of those that are none, and fails.
return static function (ContainerConfigurator $configurator): void {
    VocativeServices::register($configurator, 'pl', PolishLanguage::class);
};
