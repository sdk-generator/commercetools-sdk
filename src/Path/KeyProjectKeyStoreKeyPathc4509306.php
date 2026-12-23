<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class KeyProjectKeyStoreKeyPathc4509306 extends UriParams
{
    #[Required]
    public string $key;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $storeKey;
}
