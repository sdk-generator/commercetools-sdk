<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StoreKeyReferenceArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GraphQLStoreCartDiscountsLimitReachedError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public StoreKeyReferenceArray $stores;
}
