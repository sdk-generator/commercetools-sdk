<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\ProductSelections\ByID;

use \SDKRuntime\Request\UriParams;

final class Products extends UriParams
{
    public string $ID;

    public string $projectKey;
}
