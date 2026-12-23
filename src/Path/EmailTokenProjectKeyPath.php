<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class EmailTokenProjectKeyPath extends UriParams
{
    #[Required]
    public string $emailToken;

    #[Required]
    public string $projectKey;
}
