<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class CustomerIdProjectKeyStoreKeyPathe76128b0 extends UriParams
{
    #[Required]
    public string $customerId;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $storeKey;
}
