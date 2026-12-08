<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists\KeyKey;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'version',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'dataErasure' => 'dataErasure',
            'expand' => 'expand',
            'version' => 'version',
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

    public ?bool $dataErasure;
    /** @var list<string>|null */
    public ?array $expand;
    public int $version;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $expand
     */
    public function __construct(int $version, bool|null|\SDKGenerator\Runtime\Omitted $dataErasure = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($dataErasure !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->dataErasure = $dataErasure;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        $this->version = $version;
        $this->validateLevel('request');
    }
}
