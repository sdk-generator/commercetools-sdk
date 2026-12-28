<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StoreResourceIdentifierArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CartDiscountSetStoresAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Length(max: 500)]
    public StoreResourceIdentifierArray $stores;
}
