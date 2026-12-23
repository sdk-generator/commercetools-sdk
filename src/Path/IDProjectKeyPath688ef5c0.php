<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IDProjectKeyPath688ef5c0 extends UriParams
{
    #[Required]
    public string $ID;

    #[Required]
    public string $projectKey;
}
