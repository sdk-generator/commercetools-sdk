<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ProductProjections\KeyKey\VariantAttributes;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'filterAttributes',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'filter[attributes]' => 'filterAttributes',
            'filter[supplyChannels]' => 'filterSupplyChannels',
            'localeProjection' => 'localeProjection',
            'staged' => 'staged',
        ],
    ];

    protected const array SERIALIZATION = [
        'filter[attributes]' => 'multi',
        'filter[supplyChannels]' => 'multi',
        'localeProjection' => 'multi',
    ];

    protected const array PROPERTY_MAP = [
        'filter[attributes]' => 'filterAttributes',
        'filter[supplyChannels]' => 'filterSupplyChannels',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'filterAttributes' => 'filter[attributes]',
        'filterSupplyChannels' => 'filter[supplyChannels]',
    ];

    protected const array VALIDATION = [
        'filterAttributes' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'filterSupplyChannels' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'localeProjection' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string> */
    public array $filterAttributes;
    /** @var list<string>|null */
    public ?array $filterSupplyChannels;
    /** @var list<string>|null */
    public ?array $localeProjection;
    public ?bool $staged;

    /**
     * @param list<string> $filterAttributes
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $filterSupplyChannels
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $localeProjection
     */
    public function __construct(array $filterAttributes, array|null|\SDKGenerator\Runtime\Omitted $filterSupplyChannels = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $localeProjection = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $staged = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->filterAttributes = $filterAttributes;
        if ($filterSupplyChannels !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filterSupplyChannels = $filterSupplyChannels;
        }
        if ($localeProjection !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->localeProjection = $localeProjection;
        }
        if ($staged !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->staged = $staged;
        }
        $this->validateLevel('request');
    }
}
