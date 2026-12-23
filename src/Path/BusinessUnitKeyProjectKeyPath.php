<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class BusinessUnitKeyProjectKeyPath extends UriParams
{
    #[Required]
    public string $businessUnitKey;

    #[Required]
    public string $projectKey;
}
