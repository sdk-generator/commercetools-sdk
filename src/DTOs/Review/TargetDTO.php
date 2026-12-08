<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Review;

final class TargetDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\CommercetoolsSDK\DTOs\Product\Reference::class, \CommercetoolsSDK\DTOs\Channel\Reference::class];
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
