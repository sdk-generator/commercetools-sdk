<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class EmailTokenProjectKeyStoreKeyPath extends UriParams
{
    #[Required]
    public string $emailToken;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $storeKey;
}
