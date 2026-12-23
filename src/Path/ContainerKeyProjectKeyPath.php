<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ContainerKeyProjectKeyPath extends UriParams
{
    #[Required]
    public string $container;

    #[Required]
    public string $key;

    #[Required]
    public string $projectKey;
}
