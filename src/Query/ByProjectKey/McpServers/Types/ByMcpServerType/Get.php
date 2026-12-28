<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\McpServers\Types\ByMcpServerType;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $majorVersion;
}
