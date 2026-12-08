<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'cartId',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'cartId' => 'cartId',
            'expand' => 'expand',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'multi',
    ];

    protected const array VALIDATION = [
        'expand' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public string $cartId;
    /** @var list<string>|null */
    public ?array $expand;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $expand
     */
    public function __construct(string $cartId, array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->cartId = $cartId;
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        $this->validateLevel('request');
    }
}
