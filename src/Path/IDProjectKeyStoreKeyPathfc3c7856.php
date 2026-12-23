<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IDProjectKeyStoreKeyPathfc3c7856 extends UriParams
{
    #[Required]
    public string $ID;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $storeKey;
}
