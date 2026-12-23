<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class KeyProjectKeyPath37f3114f extends UriParams
{
    #[Required]
    public string $key;

    #[Required]
    public string $projectKey;
}
