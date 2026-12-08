<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\MatchingCartLocation;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'cartId',
        'country',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'cartId' => 'cartId',
            'country' => 'country',
            'expand' => 'expand',
            'state' => 'state',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'multi',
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
    ];

    public string $cartId;
    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $expand;
    public ?string $state;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $expand
     */
    public function __construct(string $cartId, string $country, array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $state = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->cartId = $cartId;
        $this->country = $country;
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($state !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->state = $state;
        }
        $this->validateLevel('request');
    }
}
