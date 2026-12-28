<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\ProductSelections\KeyKey;

use \SDKRuntime\Request\UriParams;

final class Products extends UriParams
{
    public string $key;

    public string $projectKey;
}
