<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Me;

use \SDKRuntime\Request\UriParams;

final class ActiveCart extends UriParams
{
    public string $projectKey;

    public string $storeKey;
}
