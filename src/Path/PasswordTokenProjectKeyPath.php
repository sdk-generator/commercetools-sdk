<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class PasswordTokenProjectKeyPath extends UriParams
{
    #[Required]
    public string $passwordToken;

    #[Required]
    public string $projectKey;
}
