<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Orders;

use \SDKRuntime\Request\UriParams;

final class Quotes extends UriParams
{
    public string $projectKey;

    public string $storeKey;
}
