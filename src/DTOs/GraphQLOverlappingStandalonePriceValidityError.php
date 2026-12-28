<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLOverlappingStandalonePriceValidityError extends DTO
{
    #[Required]
    public string $code;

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
}
