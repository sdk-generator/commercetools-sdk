<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\McpServers\Types\ByMcpServerType;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $majorVersion;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $majorVersion = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($majorVersion !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->majorVersion = $majorVersion;
        }
        $this->validateLevel('request');
    }
}
