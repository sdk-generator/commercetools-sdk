<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\Products\KeyKey;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'version',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'expand' => 'expand',
            'priceChannel' => 'priceChannel',
            'priceCountry' => 'priceCountry',
            'priceCurrency' => 'priceCurrency',
            'priceCustomerGroup' => 'priceCustomerGroup',
            'priceCustomerGroupAssignments' => 'priceCustomerGroupAssignments',
            'priceRecurrencePolicy' => 'priceRecurrencePolicy',
            'version' => 'version',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'multi',
        'priceCustomerGroupAssignments' => 'multi',
    ];

    protected const array VALIDATION = [
        'expand' => [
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
    public int $version;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $expand
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroupAssignments
     */
    public function __construct(int $version, array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceChannel = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCountry = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCurrency = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroup = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $priceCustomerGroupAssignments = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $priceRecurrencePolicy = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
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
        $this->version = $version;
        $this->validateLevel('request');
    }
}
