<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AWSLambdaDestination extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $accessKey;

    #[Required]
    public string $accessSecret;

    #[Required]
    public string $arn;
}
