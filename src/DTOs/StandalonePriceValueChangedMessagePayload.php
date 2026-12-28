<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class StandalonePriceValueChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class])]
    public HighPrecisionMoney|CentPrecisionMoney $oldValue;

    #[Required]
    public bool $staged;

    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class]), Required]
    public HighPrecisionMoney|CentPrecisionMoney $value;
}
