<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class PasswordTokenProjectKeyStoreKeyPath extends UriParams
{
    #[Required]
    public string $passwordToken;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $storeKey;
}
