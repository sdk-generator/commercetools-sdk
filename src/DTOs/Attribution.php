<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\AttributionSource;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Attribution extends DTO
{
    public string $clientId;

    #[Required]
    public AttributionSource $source;
}
