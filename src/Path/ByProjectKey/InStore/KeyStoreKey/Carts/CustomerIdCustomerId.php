<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Carts;

use \SDKRuntime\Request\UriParams;

final class CustomerIdCustomerId extends UriParams
{
    public string $customerId;

    public string $projectKey;

    public string $storeKey;
}
