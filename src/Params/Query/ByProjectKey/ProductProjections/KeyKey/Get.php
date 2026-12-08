<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\ProductProjections\KeyKey;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'expand' => 'expand',
            'filter[attributes]' => 'filterAttributes',
            'localeProjection' => 'localeProjection',
            'priceChannel' => 'priceChannel',
            'priceCountry' => 'priceCountry',
            'priceCurrency' => 'priceCurrency',
            'priceCustomerGroup' => 'priceCustomerGroup',
            'priceCustomerGroupAssignments' => 'priceCustomerGroupAssignments',
            'priceRecurrencePolicy' => 'priceRecurrencePolicy',
            'staged' => 'staged',
            'storeProjection' => 'storeProjection',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'multi',
        'filter[attributes]' => 'multi',
        'localeProjection' => 'multi',
        'priceCustomerGroupAssignments' => 'multi',
    ];

    protected const array PROPERTY_MAP = [
        'filter[attributes]' => 'filterAttributes',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'filterAttributes' => 'filter[attributes]',
    ];

    protected const array VALIDATION = [
        'expand' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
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
        'priceCustomerGroupAssignments' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $expand;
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
    /** @var list<string>|null */
    public ?array $priceCustomerGroupAssignments;
    public ?string $priceRecurrencePolicy;
    public ?bool $staged;
    public ?string $storeProjection;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $expand
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $filterAttributes
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $localeProjection
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroupAssignments
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $filterAttributes = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $localeProjection = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceChannel = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCountry = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCurrency = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroup = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroupAssignments = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceRecurrencePolicy = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $staged = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $storeProjection = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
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
        if ($priceCustomerGroupAssignments !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->priceCustomerGroupAssignments = $priceCustomerGroupAssignments;
        }
        if ($priceRecurrencePolicy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->priceRecurrencePolicy = $priceRecurrencePolicy;
        }
        if ($staged !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->staged = $staged;
        }
        if ($storeProjection !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->storeProjection = $storeProjection;
        }
        $this->validateLevel('request');
    }
}
