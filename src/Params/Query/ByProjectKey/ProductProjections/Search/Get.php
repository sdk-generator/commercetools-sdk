<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\ProductProjections\Search;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            '/text\\.[a-z]{2}(-[A-Z]{2})?/' => 'TextAZ2AZ2',
            'expand' => 'expand',
            'facet' => 'facet',
            'filter' => 'filter',
            'filter.facets' => 'filterFacets',
            'filter.query' => 'filterQuery',
            'fuzzy' => 'fuzzy',
            'fuzzyLevel' => 'fuzzyLevel',
            'limit' => 'limit',
            'localeProjection' => 'localeProjection',
            'markMatchingVariants' => 'markMatchingVariants',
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
        ],
    ];

    protected const array SERIALIZATION = [
        '/text\\.[a-z]{2}(-[A-Z]{2})?/' => 'multi',
        'expand' => 'multi',
        'facet' => 'multi',
        'filter' => 'multi',
        'filter.facets' => 'multi',
        'filter.query' => 'multi',
        'localeProjection' => 'multi',
        'priceCustomerGroupAssignments' => 'multi',
        'sort' => 'multi',
    ];

    protected const array PROPERTY_MAP = [
        '/text\\.[a-z]{2}(-[A-Z]{2})?/' => 'TextAZ2AZ2',
        'filter.facets' => 'filterFacets',
        'filter.query' => 'filterQuery',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'TextAZ2AZ2' => '/text\\.[a-z]{2}(-[A-Z]{2})?/',
        'filterFacets' => 'filter.facets',
        'filterQuery' => 'filter.query',
    ];

    protected const array VALIDATION = [
        'TextAZ2AZ2' => [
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
        'facet' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'filter' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'filterFacets' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'filterQuery' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'fuzzyLevel' => [
            'minimum' => 0,
            'maximum' => 2,
            'format' => 'int32',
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
            'minimum' => 0,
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
    ];

    /** @var list<string>|null */
    public ?array $TextAZ2AZ2;
    /** @var list<string>|null */
    public ?array $expand;
    /** @var list<string>|null */
    public ?array $facet;
    /** @var list<string>|null */
    public ?array $filter;
    /** @var list<string>|null */
    public ?array $filterFacets;
    /** @var list<string>|null */
    public ?array $filterQuery;
    public ?bool $fuzzy;
    public ?int $fuzzyLevel {
        set {
            $this->assigning('fuzzyLevel', $value);
            $this->fuzzyLevel = $value;
        }
    }
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $localeProjection;
    public ?bool $markMatchingVariants;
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

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $TextAZ2AZ2
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $expand
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $facet
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $filter
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $filterFacets
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $filterQuery
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $localeProjection
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroupAssignments
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $sort
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $TextAZ2AZ2 = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $facet = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $filter = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $filterFacets = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $filterQuery = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $fuzzy = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $fuzzyLevel = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $localeProjection = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $markMatchingVariants = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceChannel = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCountry = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCurrency = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroup = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroupAssignments = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceRecurrencePolicy = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $staged = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $storeProjection = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($TextAZ2AZ2 !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->TextAZ2AZ2 = $TextAZ2AZ2;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($facet !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->facet = $facet;
        }
        if ($filter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filter = $filter;
        }
        if ($filterFacets !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filterFacets = $filterFacets;
        }
        if ($filterQuery !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filterQuery = $filterQuery;
        }
        if ($fuzzy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->fuzzy = $fuzzy;
        }
        if ($fuzzyLevel !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->fuzzyLevel = $fuzzyLevel;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($localeProjection !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->localeProjection = $localeProjection;
        }
        if ($markMatchingVariants !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->markMatchingVariants = $markMatchingVariants;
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
        $this->validateLevel('request');
    }
}
