<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\AuthenticationMode3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SqsDestination extends DTO
{
    #[Required]
    public string $type;

    public string $accessKey;

    public string $accessSecret;

    public AuthenticationMode3 $authenticationMode;

    #[Required]
    public string $queueUrl;

    #[Required]
    public string $region;
}
