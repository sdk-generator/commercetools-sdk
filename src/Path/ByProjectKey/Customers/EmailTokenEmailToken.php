<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\Customers;

use \SDKRuntime\Request\UriParams;

final class EmailTokenEmailToken extends UriParams
{
    public string $emailToken;

    public string $projectKey;
}
