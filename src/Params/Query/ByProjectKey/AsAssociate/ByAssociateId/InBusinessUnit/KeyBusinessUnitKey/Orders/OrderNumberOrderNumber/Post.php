<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\OrderNumberOrderNumber;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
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

    /** @var list<string>|null */
    public ?array $expand;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $expand
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        $this->validateLevel('request');
    }
}
