<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IDProjectKeyPath2a8419ba extends UriParams
{
    #[Required]
    public string $ID;

    #[Required]
    public string $projectKey;
}
