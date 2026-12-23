<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CustomerSetStoresActionStores;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerSetStoresAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public CustomerSetStoresActionStores $stores;
}
