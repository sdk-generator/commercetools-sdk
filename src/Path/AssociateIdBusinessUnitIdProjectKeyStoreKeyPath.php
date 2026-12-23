<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class AssociateIdBusinessUnitIdProjectKeyStoreKeyPath extends UriParams
{
    #[Required]
    public string $associateId;

    #[Required]
    public string $businessUnitId;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $storeKey;
}
