<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ContainerProjectKeyPath extends UriParams
{
    #[Required]
    public string $container;

    #[Required]
    public string $projectKey;
}
