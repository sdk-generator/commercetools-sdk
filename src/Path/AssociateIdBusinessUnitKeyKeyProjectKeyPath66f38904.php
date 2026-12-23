<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class AssociateIdBusinessUnitKeyKeyProjectKeyPath66f38904 extends UriParams
{
    #[Required]
    public string $associateId;

    #[Required]
    public string $businessUnitKey;

    #[Required]
    public string $key;

    #[Required]
    public string $projectKey;
}
