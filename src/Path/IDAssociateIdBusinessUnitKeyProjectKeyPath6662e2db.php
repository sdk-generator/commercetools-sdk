<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IDAssociateIdBusinessUnitKeyProjectKeyPath6662e2db extends UriParams
{
    #[Required]
    public string $ID;

    #[Required]
    public string $associateId;

    #[Required]
    public string $businessUnitKey;

    #[Required]
    public string $projectKey;
}
