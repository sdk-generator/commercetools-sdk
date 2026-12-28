<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\Carts;

use \SDKRuntime\Request\UriParams;

final class CustomerIdCustomerId extends UriParams
{
    public string $customerId;

    public string $projectKey;
}
