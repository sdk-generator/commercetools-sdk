<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Me\Email;

use \SDKRuntime\Request\UriParams;

final class Confirm extends UriParams
{
    public string $projectKey;

    public string $storeKey;
}
