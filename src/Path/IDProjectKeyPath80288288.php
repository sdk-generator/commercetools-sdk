<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IDProjectKeyPath80288288 extends UriParams
{
    #[Required]
    public string $ID;

    #[Required]
    public string $projectKey;
}
