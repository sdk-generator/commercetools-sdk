<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLValidityLockConflictError extends DTO
{
    #[Required]
    public string $code;

    public ChannelResourceIdentifier $channel;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    #[Required, Pattern('^[A-Z]{3}0?$')]
    public string $currency;

    public CustomerGroupResourceIdentifier $customerGroup;

    public RecurrencePolicyResourceIdentifier $recurrencePolicy;

    #[Required]
    public string $sku;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
