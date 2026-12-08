<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\MatchingOrderedit;

final class Head extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'country',
        'orderEditId',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'country' => 'country',
            'orderEditId' => 'orderEditId',
            'state' => 'state',
        ],
    ];

    protected const array VALIDATION = [
        'country' => [
            'pattern' => '^[A-Z]{2}$',
        ],
    ];

    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    public string $orderEditId;
    public ?string $state;

    public function __construct(string $country, string $orderEditId, string|null|\SDKGenerator\Runtime\Omitted $state = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->country = $country;
        $this->orderEditId = $orderEditId;
        if ($state !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->state = $state;
        }
        $this->validateLevel('request');
    }
}
