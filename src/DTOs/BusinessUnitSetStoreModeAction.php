<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StoreResourceIdentifierArray;
use \CommercetoolsSDK\Enums\BusinessUnitStoreMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitSetStoreModeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public BusinessUnitStoreMode $storeMode;

    public StoreResourceIdentifierArray $stores;
}
