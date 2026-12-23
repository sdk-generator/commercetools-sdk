<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartDiscountSetStoresActionStores;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class CartDiscountSetStoresAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Items(max: 500)]
    public CartDiscountSetStoresActionStores $stores;
}
