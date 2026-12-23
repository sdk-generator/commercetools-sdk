<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ProductIDProjectKeyStoreKeyPath extends UriParams
{
    #[Required]
    public string $productID;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $storeKey;
}
