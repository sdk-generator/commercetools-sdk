<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\PriceTierDraftArray;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class QueryPrice extends DTO
{
    public ChannelReference $channel;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    public CustomFields $custom;

    public CustomerGroupReference $customerGroup;

    public DiscountedPriceDraft $discounted;

    public string $id;

    public PriceTierDraftArray $tiers;

    public string $validFrom;

    public string $validUntil;

    #[Required]
    public Money $value;
}
