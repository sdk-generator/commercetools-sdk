<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Customers\Email;

use \SDKRuntime\Request\UriParams;

final class Confirm extends UriParams
{
    public string $projectKey;

    public string $storeKey;
}
