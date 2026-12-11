<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\McpServers\Types;

final class ByMcpServerType extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'mcpServerType',
        'projectKey',
    ];

    public string $mcpServerType;
    public string $projectKey;

    public function __construct(string $mcpServerType, string $projectKey)
    {
        $this->mcpServerType = $mcpServerType;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
