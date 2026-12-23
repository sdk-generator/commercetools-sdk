<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class AssociateIdProjectKeyPath extends UriParams
{
    #[Required]
    public string $associateId;

    #[Required]
    public string $projectKey;
}
