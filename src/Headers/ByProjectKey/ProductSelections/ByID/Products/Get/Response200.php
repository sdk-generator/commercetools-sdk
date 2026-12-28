<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Headers\ByProjectKey\ProductSelections\ByID\Products\Get;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response200 extends Headers
{
    #[Wire('X-DEPRECATION-NOTICE')]
    public string $XDEPRECATIONNOTICE;
}
