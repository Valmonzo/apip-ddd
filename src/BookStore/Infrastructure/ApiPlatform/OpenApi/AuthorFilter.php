<?php

declare(strict_types=1);

namespace App\BookStore\Infrastructure\ApiPlatform\OpenApi;

use ApiPlatform\Metadata\FilterInterface;
use Symfony\Component\TypeInfo\TypeIdentifier;

final readonly class AuthorFilter implements FilterInterface
{
    #[\Override]
    public function getDescription(string $resourceClass): array
    {
        return [
            'author' => [
                'property' => 'author',
                'type' => TypeIdentifier::STRING->value,
                'required' => false,
            ],
        ];
    }
}
