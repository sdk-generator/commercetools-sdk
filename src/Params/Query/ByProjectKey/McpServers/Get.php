<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\McpServers;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'limit' => 'limit',
            'offset' => 'offset',
            'sort' => 'sort',
            'withTotal' => 'withTotal',
        ],
    ];

    protected const array SERIALIZATION = [
        'sort' => 'multi',
    ];

    protected const array VALIDATION = [
        'limit' => [
            'minimum' => 0,
            'maximum' => 500,
            'format' => 'int32',
        ],
        'offset' => [
            'maximum' => 10000,
            'format' => 'int32',
        ],
        'sort' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $sort;
    public ?bool $withTotal;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $sort
     */
    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $withTotal = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        if ($sort !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort = $sort;
        }
        if ($withTotal !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->withTotal = $withTotal;
        }
        $this->validateLevel('request');
    }
}
