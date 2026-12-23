<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{NullableMixedMap, StoreCartDiscountsLimitReachedErrorStores};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class StoreCartDiscountsLimitReachedError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public StoreCartDiscountsLimitReachedErrorStores $stores;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
