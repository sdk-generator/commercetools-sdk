<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\VariantProjections;

final class Head extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'filter[attributes]' => 'filterAttributes',
            'localeProjection' => 'localeProjection',
            'priceChannel' => 'priceChannel',
            'priceCountry' => 'priceCountry',
            'priceCurrency' => 'priceCurrency',
            'priceCustomerGroup' => 'priceCustomerGroup',
            'staged' => 'staged',
            'where' => 'where',
        ],
    ];

    protected const array SERIALIZATION = [
        'filter[attributes]' => 'multi',
        'localeProjection' => 'multi',
        'where' => 'multi',
    ];

    protected const array PROPERTY_MAP = [
        'filter[attributes]' => 'filterAttributes',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'filterAttributes' => 'filter[attributes]',
    ];

    protected const array VALIDATION = [
        'filterAttributes' => [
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
        'priceCountry' => [
            'pattern' => '^[A-Z]{2}$',
        ],
        'priceCurrency' => [
            'pattern' => '^[A-Z]{3}0?$',
        ],
        'where' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $filterAttributes;
    /** @var list<string>|null */
    public ?array $localeProjection;
    public ?string $priceChannel;
    public ?string $priceCountry {
        set {
            $this->assigning('priceCountry', $value);
            $this->priceCountry = $value;
        }
    }
    public ?string $priceCurrency {
        set {
            $this->assigning('priceCurrency', $value);
            $this->priceCurrency = $value;
        }
    }
    public ?string $priceCustomerGroup;
    public ?bool $staged;
    /** @var list<string>|null */
    public ?array $where;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $filterAttributes
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $localeProjection
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $where
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $filterAttributes = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $localeProjection = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceChannel = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCountry = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCurrency = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroup = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $staged = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $where = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($filterAttributes !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filterAttributes = $filterAttributes;
        }
        if ($localeProjection !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->localeProjection = $localeProjection;
        }
        if ($priceChannel !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->priceChannel = $priceChannel;
        }
        if ($priceCountry !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->priceCountry = $priceCountry;
        }
        if ($priceCurrency !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->priceCurrency = $priceCurrency;
        }
        if ($priceCustomerGroup !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->priceCustomerGroup = $priceCustomerGroup;
        }
        if ($staged !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->staged = $staged;
        }
        if ($where !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->where = $where;
        }
        $this->validateLevel('request');
    }
}
