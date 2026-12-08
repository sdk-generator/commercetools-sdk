<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ReplicaMyCartDraft;

final class ReferenceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\CommercetoolsSDK\DTOs\Cart\Reference::class, \CommercetoolsSDK\DTOs\Order\Reference::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'typeId',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'typeId',
            ],
        ],
    ];
}
