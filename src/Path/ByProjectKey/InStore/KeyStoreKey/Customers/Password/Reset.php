<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Customers\Password;

use \SDKRuntime\Request\UriParams;

final class Reset extends UriParams
{
    public string $projectKey;

    public string $storeKey;
}
