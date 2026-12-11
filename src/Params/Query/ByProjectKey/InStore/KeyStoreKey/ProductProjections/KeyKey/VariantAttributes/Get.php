<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ProductProjections\KeyKey\VariantAttributes;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'filterAttributes',
    ];

    protected const array SERIALIZATION = [
        'filter[attributes]' => 'multi',
        'filter[supplyChannels]' => 'multi',
        'localeProjection' => 'multi',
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
    #[\SDKGenerator\Runtime\Wire('filter[attributes]')]
    public array $filterAttributes;
    /** @var list<string>|null */
    #[\SDKGenerator\Runtime\Wire('filter[supplyChannels]')]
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
