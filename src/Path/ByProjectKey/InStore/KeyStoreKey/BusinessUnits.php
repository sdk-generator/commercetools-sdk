<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey;

use \SDKRuntime\Request\UriParams;

final class BusinessUnits extends UriParams
{
    public string $projectKey;

    public string $storeKey;
}
