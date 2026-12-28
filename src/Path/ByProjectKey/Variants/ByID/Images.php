<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\Variants\ByID;

use \SDKRuntime\Request\UriParams;

final class Images extends UriParams
{
    public string $ID;

    public string $projectKey;
}
