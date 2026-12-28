<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\McpServers\Types;

use \SDKRuntime\Request\UriParams;

final class ByMcpServerType extends UriParams
{
    public string $mcpServerType;

    public string $projectKey;
}
