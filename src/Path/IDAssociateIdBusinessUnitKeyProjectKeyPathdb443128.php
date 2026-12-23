<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IDAssociateIdBusinessUnitKeyProjectKeyPathdb443128 extends UriParams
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
