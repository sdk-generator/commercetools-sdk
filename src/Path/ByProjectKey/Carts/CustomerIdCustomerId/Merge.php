<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\Carts\CustomerIdCustomerId;

use \SDKRuntime\Request\UriParams;

final class Merge extends UriParams
{
    public string $customerId;

    public string $projectKey;
}
