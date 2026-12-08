<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\McpServers\Types\ByMcpServerType;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'majorVersion' => 'majorVersion',
        ],
    ];

    public ?string $majorVersion;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $majorVersion = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($majorVersion !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->majorVersion = $majorVersion;
        }
        $this->validateLevel('request');
    }
}
