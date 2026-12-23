<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\CartDiscountStoresSetMessagePayloadStores;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountStoresSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public CartDiscountStoresSetMessagePayloadStores $stores;
}
