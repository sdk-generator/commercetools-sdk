<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IDProjectKeyStoreKeyPath62fedde9 extends UriParams
{
    #[Required]
    public string $ID;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $storeKey;
}
