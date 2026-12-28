<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Orders;

use \SDKRuntime\Request\UriParams;

final class OrderNumberOrderNumber extends UriParams
{
    public string $orderNumber;

    public string $projectKey;

    public string $storeKey;
}
