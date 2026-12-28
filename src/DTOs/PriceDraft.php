<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\PriceTierDraftArray;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class PriceDraft extends DTO
{
    public ChannelResourceIdentifier $channel;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    public CustomFieldsDraft $custom;

    public CustomerGroupResourceIdentifier $customerGroup;

    public DiscountedPriceDraft $discounted;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public RecurrencePolicyResourceIdentifier $recurrencePolicy;

    public PriceTierDraftArray $tiers;

    public string $validFrom;

    public string $validUntil;

    #[Required]
    public Money $value;
}
