<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class OverlappingStandalonePriceValidityError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public ChannelResourceIdentifier $channel;

    #[Required]
    public StandalonePriceReference $conflictingStandalonePrice;

    public string $conflictingValidFrom;

    public string $conflictingValidUntil;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    #[Required, Pattern('^[A-Z]{3}0?$')]
    public string $currency;

    public CustomerGroupResourceIdentifier $customerGroup;

    #[Required]
    public string $sku;

    public string $validFrom;

    public string $validUntil;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
