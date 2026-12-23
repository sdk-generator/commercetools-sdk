<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class AssociateIdKeyProjectKeyPathe3a68f73 extends UriParams
{
    #[Required]
    public string $associateId;

    #[Required]
    public string $key;

    #[Required]
    public string $projectKey;
}
