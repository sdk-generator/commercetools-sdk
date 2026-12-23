<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\BusinessUnitSetStoresActionStores;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitSetStoresAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public BusinessUnitSetStoresActionStores $stores;
}
