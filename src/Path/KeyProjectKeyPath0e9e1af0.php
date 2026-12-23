<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class KeyProjectKeyPath0e9e1af0 extends UriParams
{
    #[Required]
    public string $key;

    #[Required]
    public string $projectKey;
}
