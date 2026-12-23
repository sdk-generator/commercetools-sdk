<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class CustomerIdProjectKeyPath5286cc3f extends UriParams
{
    #[Required]
    public string $customerId;

    #[Required]
    public string $projectKey;
}
