<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class PostByProjectKeyOrdersByIDResponse200Headers extends Headers
{
    #[Wire('X-DEPRECATION-NOTICE')]
    public string $XDEPRECATIONNOTICE;
}
