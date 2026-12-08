<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\MatchingLocation;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'country',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'country' => 'country',
            'currency' => 'currency',
            'expand' => 'expand',
            'sort' => 'sort',
            'state' => 'state',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'multi',
        'sort' => 'multi',
    ];

    protected const array VALIDATION = [
        'country' => [
            'pattern' => '^[A-Z]{2}$',
        ],
        'expand' => [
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

    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    public ?string $currency;
    /** @var list<string>|null */
    public ?array $expand;
    /** @var list<string>|null */
    public ?array $sort;
    public ?string $state;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $expand
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $sort
     */
    public function __construct(string $country, string|null|\SDKGenerator\Runtime\Omitted $currency = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $state = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->country = $country;
        if ($currency !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->currency = $currency;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($sort !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort = $sort;
        }
        if ($state !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->state = $state;
        }
        $this->validateLevel('request');
    }
}
