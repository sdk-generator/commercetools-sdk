<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class KeyProjectKeyPath8d5aa6ad extends UriParams
{
    #[Required]
    public string $key;

    #[Required]
    public string $projectKey;
}
