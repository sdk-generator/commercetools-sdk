<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\Orders\Edits;

use \SDKRuntime\Request\UriParams;

final class ByID extends UriParams
{
    public string $ID;

    public string $projectKey;
}
