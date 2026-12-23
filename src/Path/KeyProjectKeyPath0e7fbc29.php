<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class KeyProjectKeyPath0e7fbc29 extends UriParams
{
    #[Required]
    public string $key;

    #[Required]
    public string $projectKey;
}
