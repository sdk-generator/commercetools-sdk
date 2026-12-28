<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\Products\KeyKey;

use \SDKRuntime\Request\UriParams;

final class ProductSelections extends UriParams
{
    public string $key;

    public string $projectKey;
}
