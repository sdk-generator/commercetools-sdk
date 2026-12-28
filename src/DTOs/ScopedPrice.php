<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ScopedPrice extends DTO
{
    public ChannelReference $channel;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class]), Required]
    public HighPrecisionMoney|CentPrecisionMoney $currentValue;

    public CustomFields $custom;

    public CustomerGroupReference $customerGroup;

    public DiscountedPrice $discounted;

    #[Required]
    public string $id;

    public string $validFrom;

    public string $validUntil;

    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class]), Required]
    public HighPrecisionMoney|CentPrecisionMoney $value;
}
