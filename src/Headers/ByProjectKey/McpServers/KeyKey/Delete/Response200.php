<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Headers\ByProjectKey\McpServers\KeyKey\Delete;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response200 extends Headers
{
    #[Wire('X-DEPRECATION-NOTICE')]
    public string $XDEPRECATIONNOTICE;
}
