<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\AwsAuthenticationMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SqsDestination extends DTO
{
    #[Required]
    public string $type;

    public string $accessKey;

    public string $accessSecret;

    public AwsAuthenticationMode $authenticationMode;

    #[Required]
    public string $queueUrl;

    #[Required]
    public string $region;
}
