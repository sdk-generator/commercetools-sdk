<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\Variants;

final class Head extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'where',
    ];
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

    /** @var list<string> */
    public array $where;

    /**
     * @param list<string> $where
     */
    public function __construct(array $where)
    {
        $this->where = $where;
        $this->validateLevel('request');
    }
}
