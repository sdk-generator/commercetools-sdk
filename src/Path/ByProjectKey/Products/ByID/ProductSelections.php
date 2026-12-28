<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\Products\ByID;

use \SDKRuntime\Request\UriParams;

final class ProductSelections extends UriParams
{
    public string $ID;

    public string $projectKey;
}
