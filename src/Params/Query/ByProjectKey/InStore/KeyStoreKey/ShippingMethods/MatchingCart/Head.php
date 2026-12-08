<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart;

final class Head extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'cartId',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'cartId' => 'cartId',
        ],
    ];

    public string $cartId;

    public function __construct(string $cartId)
    {
        $this->cartId = $cartId;
        $this->validateLevel('request');
    }
}
