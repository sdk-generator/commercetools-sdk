<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\PriceTierArray;
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Price extends DTO
{
    public ChannelReference $channel;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    public CustomFields $custom;

    public CustomerGroupReference $customerGroup;

    public DiscountedPrice $discounted;

    #[Required]
    public string $id;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public RecurrencePolicyReference $recurrencePolicy;

    public PriceTierArray $tiers;

    public string $validFrom;

    public string $validUntil;

    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class]), Required]
    public HighPrecisionMoney|CentPrecisionMoney $value;
}
