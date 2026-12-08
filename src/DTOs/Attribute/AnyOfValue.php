<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

final class AnyOfValue extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', 'float', 'string', 'string', 'string', 'bool', \CommercetoolsSDK\DTOs\Attribute\LocalizedEnumValue::class, \CommercetoolsSDK\DTOs\Attribute\PlainEnumValue::class, \CommercetoolsSDK\DTOs\Reference::class, \CommercetoolsSDK\DTOs\Money::class, \CommercetoolsSDK\DTOs\LocalizedString::class, \CommercetoolsSDK\Collections\ValueVariant12Collection::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
        ],
        [
            'json' => [
                'number',
            ],
        ],
        [
            'json' => [
                'string',
            ],
        ],
        [
            'json' => [
                'string',
            ],
        ],
        [
            'json' => [
                'string',
            ],
        ],
        [
            'json' => [
                'boolean',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'key',
                'label',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'key',
                'label',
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
        [
            'json' => [
                'object',
            ],
            'required' => [
                'centAmount',
                'currencyCode',
            ],
        ],
        [
            'json' => [
                'object',
            ],
        ],
        [
            'json' => [
                'array',
            ],
        ],
    ];
}
