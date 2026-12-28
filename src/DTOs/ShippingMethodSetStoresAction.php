<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StoreResourceIdentifierArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ShippingMethodSetStoresAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Length(max: 100)]
    public StoreResourceIdentifierArray $stores;
}
