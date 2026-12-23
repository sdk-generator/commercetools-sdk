<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{GraphQLStoreCartDiscountsLimitReachedErrorStores, NullableMixedMap};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLStoreCartDiscountsLimitReachedError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public GraphQLStoreCartDiscountsLimitReachedErrorStores $stores;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
