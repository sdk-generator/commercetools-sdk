<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ProductKeyProjectKeyStoreKeyPath extends UriParams
{
    #[Required]
    public string $productKey;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $storeKey;
}
