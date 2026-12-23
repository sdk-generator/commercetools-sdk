<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class McpServerTypeProjectKeyPath extends UriParams
{
    #[Required]
    public string $mcpServerType;

    #[Required]
    public string $projectKey;
}
