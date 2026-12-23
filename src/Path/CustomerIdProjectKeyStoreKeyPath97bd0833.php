<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class CustomerIdProjectKeyStoreKeyPath97bd0833 extends UriParams
{
    #[Required]
    public string $customerId;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $storeKey;
}
