<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring;

use \SDKRuntime\Request\UriParams;

final class Images extends UriParams
{
    public string $productKey;

    public string $projectKey;

    public string $storeKey;
}
