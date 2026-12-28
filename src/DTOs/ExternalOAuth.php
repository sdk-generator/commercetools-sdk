<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ExternalOAuth extends DTO
{
    #[Required, Pattern('^[^ ].+[^ ]$')]
    public string $authorizationHeader;

    #[Required]
    public string $url;
}
