<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\Orders\Edits\ByID;

use \SDKRuntime\Request\UriParams;

final class Apply extends UriParams
{
    public string $ID;

    public string $projectKey;
}
