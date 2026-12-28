<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\Me\ShoppingLists;

use \SDKRuntime\Request\UriParams;

final class KeyKey extends UriParams
{
    public string $key;

    public string $projectKey;
}
