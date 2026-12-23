<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class AssociateIdBusinessUnitKeyOrderNumberProjectKeyPath extends UriParams
{
    #[Required]
    public string $associateId;

    #[Required]
    public string $businessUnitKey;

    #[Required]
    public string $orderNumber;

    #[Required]
    public string $projectKey;
}
