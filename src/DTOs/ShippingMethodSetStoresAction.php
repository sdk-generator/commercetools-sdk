<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ShippingMethodSetStoresActionStores;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ShippingMethodSetStoresAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Items(max: 100)]
    public ShippingMethodSetStoresActionStores $stores;
}
