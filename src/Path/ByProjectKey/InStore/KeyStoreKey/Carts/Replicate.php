<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Carts;

use \SDKRuntime\Request\UriParams;

final class Replicate extends UriParams
{
    public string $projectKey;

    public string $storeKey;
}
