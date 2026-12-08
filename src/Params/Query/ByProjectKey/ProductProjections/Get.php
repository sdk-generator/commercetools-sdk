<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\ProductProjections;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            '/^var[.][a-zA-Z0-9]+$/' => 'VarAZAZ09',
            'expand' => 'expand',
            'filter[attributes]' => 'filterAttributes',
            'limit' => 'limit',
            'localeProjection' => 'localeProjection',
            'offset' => 'offset',
            'priceChannel' => 'priceChannel',
            'priceCountry' => 'priceCountry',
            'priceCurrency' => 'priceCurrency',
            'priceCustomerGroup' => 'priceCustomerGroup',
            'priceCustomerGroupAssignments' => 'priceCustomerGroupAssignments',
            'priceRecurrencePolicy' => 'priceRecurrencePolicy',
            'sort' => 'sort',
            'staged' => 'staged',
            'storeProjection' => 'storeProjection',
            'where' => 'where',
            'withTotal' => 'withTotal',
        ],
    ];

    protected const array SERIALIZATION = [
        '/^var[.][a-zA-Z0-9]+$/' => 'multi',
        'expand' => 'multi',
        'filter[attributes]' => 'multi',
        'localeProjection' => 'multi',
        'priceCustomerGroupAssignments' => 'multi',
        'sort' => 'multi',
        'where' => 'multi',
    ];

    protected const array PROPERTY_MAP = [
        '/^var[.][a-zA-Z0-9]+$/' => 'VarAZAZ09',
        'filter[attributes]' => 'filterAttributes',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'VarAZAZ09' => '/^var[.][a-zA-Z0-9]+$/',
        'filterAttributes' => 'filter[attributes]',
    ];

    protected const array VALIDATION = [
        'VarAZAZ09' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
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
        'limit' => [
            'minimum' => 0,
            'maximum' => 500,
            'format' => 'int32',
        ],
        'localeProjection' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'offset' => [
            'maximum' => 10000,
            'format' => 'int32',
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
        'sort' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'where' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $VarAZAZ09;
    /** @var list<string>|null */
    public ?array $expand;
    /** @var list<string>|null */
    public ?array $filterAttributes;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $localeProjection;
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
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
    /** @var list<string>|null */
    public ?array $sort;
    public ?bool $staged;
    public ?string $storeProjection;
    /** @var list<string>|null */
    public ?array $where;
    public ?bool $withTotal;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $VarAZAZ09
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $expand
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $filterAttributes
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $localeProjection
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroupAssignments
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $sort
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $where
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $VarAZAZ09 = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $filterAttributes = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $localeProjection = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceChannel = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCountry = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCurrency = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroup = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroupAssignments = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceRecurrencePolicy = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $staged = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $storeProjection = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $where = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $withTotal = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($VarAZAZ09 !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->VarAZAZ09 = $VarAZAZ09;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($filterAttributes !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filterAttributes = $filterAttributes;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($localeProjection !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->localeProjection = $localeProjection;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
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
        if ($sort !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort = $sort;
        }
        if ($staged !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->staged = $staged;
        }
        if ($storeProjection !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->storeProjection = $storeProjection;
        }
        if ($where !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->where = $where;
        }
        if ($withTotal !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->withTotal = $withTotal;
        }
        $this->validateLevel('request');
    }
}
