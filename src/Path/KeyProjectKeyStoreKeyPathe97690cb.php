<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class KeyProjectKeyStoreKeyPathe97690cb extends UriParams
{
    #[Required]
    public string $key;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $storeKey;
}
