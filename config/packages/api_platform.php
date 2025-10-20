<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Webmozart\Assert\InvalidArgumentException;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->extension('api_platform', [
        'mapping' => [
            'paths' => [
                '%kernel.project_dir%/src/BookStore/Infrastructure/ApiPlatform/Resource/',
                '%kernel.project_dir%/src/Subscription/Entity/',
            ],
        ],
        'formats' => [
            'json' => ['application/json'],
            'jsonld' => ['application/ld+json'],
        ],
        'patch_formats' => [
            'json' => ['application/merge-patch+json'],
        ],
        'swagger' => [
            'versions' => [3],
        ],
    ]);
};
