<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\ShippingMethods;

use \SDKRuntime\Request\UriParams;

final class MatchingCart extends UriParams
{
    public string $projectKey;

    public string $storeKey;
}
