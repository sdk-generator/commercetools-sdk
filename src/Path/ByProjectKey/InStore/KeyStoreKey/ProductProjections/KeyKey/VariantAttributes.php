<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\ProductProjections\KeyKey;

use \SDKRuntime\Request\UriParams;

final class VariantAttributes extends UriParams
{
    public string $key;

    public string $projectKey;

    public string $storeKey;
}
