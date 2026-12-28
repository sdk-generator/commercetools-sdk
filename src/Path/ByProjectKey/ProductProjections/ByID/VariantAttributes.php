<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\ProductProjections\ByID;

use \SDKRuntime\Request\UriParams;

final class VariantAttributes extends UriParams
{
    public string $ID;

    public string $projectKey;
}
