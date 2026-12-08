<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists;

final class Head extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'where' => 'where',
        ],
    ];

    protected const array SERIALIZATION = [
        'where' => 'multi',
    ];

    protected const array VALIDATION = [
        'where' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $where;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $where
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $where = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($where !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->where = $where;
        }
        $this->validateLevel('request');
    }
}
