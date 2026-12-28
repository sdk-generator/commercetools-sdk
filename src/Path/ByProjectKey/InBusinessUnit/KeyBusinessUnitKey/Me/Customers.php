<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InBusinessUnit\KeyBusinessUnitKey\Me;

use \SDKRuntime\Request\UriParams;

final class Customers extends UriParams
{
    public string $businessUnitKey;

    public string $projectKey;
}
