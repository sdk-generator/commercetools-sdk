<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\CustomObjects\ByContainer;

use \SDKRuntime\Request\UriParams;

final class ByKey extends UriParams
{
    public string $container;

    public string $key;

    public string $projectKey;
}
