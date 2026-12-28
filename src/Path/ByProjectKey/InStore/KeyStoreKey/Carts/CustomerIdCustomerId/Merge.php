<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Carts\CustomerIdCustomerId;

use \SDKRuntime\Request\UriParams;

final class Merge extends UriParams
{
    public string $customerId;

    public string $projectKey;

    public string $storeKey;
}
