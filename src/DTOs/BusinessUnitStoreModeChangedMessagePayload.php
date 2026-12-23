<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    BusinessUnitStoreModeChangedMessagePayloadOldStores, BusinessUnitStoreModeChangedMessagePayloadStores
};
use \CommercetoolsSDK\Enums\BusinessUnitStoreMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitStoreModeChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public BusinessUnitStoreMode $oldStoreMode;

    #[Required]
    public BusinessUnitStoreModeChangedMessagePayloadOldStores $oldStores;

    #[Required]
    public BusinessUnitStoreMode $storeMode;

    #[Required]
    public BusinessUnitStoreModeChangedMessagePayloadStores $stores;
}
