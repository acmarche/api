<?php

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $container): void {
    $container->extension('twig', [
        'paths' => [
            '%kernel.project_dir%/src/AcMarche/Issep/templates' => 'AcMarcheIssep',
        ],
    ]);
};
