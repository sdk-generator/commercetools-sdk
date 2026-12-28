<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\CustomObjects;

use \SDKRuntime\Request\UriParams;

final class ByContainer extends UriParams
{
    public string $container;

    public string $projectKey;
}
