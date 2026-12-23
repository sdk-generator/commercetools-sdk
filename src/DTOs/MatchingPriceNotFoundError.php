<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MatchingPriceNotFoundError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public ChannelReference $channel;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    #[Pattern('^[A-Z]{3}0?$')]
    public string $currency;

    public CustomerGroupReference $customerGroup;

    #[Required]
    public string $productId;

    #[Required]
    public int $variantId;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
