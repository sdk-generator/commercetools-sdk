<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StandalonePriceValidFromAndUntilSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public string $previousValidFrom;

    public string $previousValidUntil;

    public string $validFrom;

    public string $validUntil;
}
