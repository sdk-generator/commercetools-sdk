<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\Me\QuoteRequests;

use \SDKRuntime\Request\UriParams;

final class ByID extends UriParams
{
    public string $ID;

    public string $projectKey;
}
