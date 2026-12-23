<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IDProjectKeyPath2754ee2c extends UriParams
{
    #[Required]
    public string $ID;

    #[Required]
    public string $projectKey;
}
