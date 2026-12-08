<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\MatchingCartLocation;

final class Head extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'cartId',
        'country',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'cartId' => 'cartId',
            'country' => 'country',
            'state' => 'state',
        ],
    ];

    protected const array VALIDATION = [
        'country' => [
            'pattern' => '^[A-Z]{2}$',
        ],
    ];

    public string $cartId;
    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    public ?string $state;

    public function __construct(string $cartId, string $country, string|null|\SDKGenerator\Runtime\Omitted $state = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->cartId = $cartId;
        $this->country = $country;
        if ($state !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->state = $state;
        }
        $this->validateLevel('request');
    }
}
