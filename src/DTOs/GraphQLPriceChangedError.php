<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{NullableMixedMap, Strings};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLPriceChangedError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public Strings $lineItems;

    #[Required]
    public bool $shipping;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
