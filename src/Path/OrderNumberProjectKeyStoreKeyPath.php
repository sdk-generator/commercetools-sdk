<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class OrderNumberProjectKeyStoreKeyPath extends UriParams
{
    #[Required]
    public string $orderNumber;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $storeKey;
}
