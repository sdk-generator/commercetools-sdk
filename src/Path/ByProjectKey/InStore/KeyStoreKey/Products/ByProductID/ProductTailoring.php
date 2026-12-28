<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Products\ByProductID;

use \SDKRuntime\Request\UriParams;

final class ProductTailoring extends UriParams
{
    public string $productID;

    public string $projectKey;

    public string $storeKey;
}
