<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\Subscriptions\ByID;

use \SDKRuntime\Request\UriParams;

final class Health extends UriParams
{
    public string $ID;

    public string $projectKey;
}
