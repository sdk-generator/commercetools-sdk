<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    StoreProductSelectionsChangedMessagePayloadAddedProductSelections,
    StoreProductSelectionsChangedMessagePayloadRemovedProductSelections,
    StoreProductSelectionsChangedMessagePayloadUpdatedProductSelections
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreProductSelectionsChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public StoreProductSelectionsChangedMessagePayloadAddedProductSelections $addedProductSelections;

    public StoreProductSelectionsChangedMessagePayloadRemovedProductSelections $removedProductSelections;

    public StoreProductSelectionsChangedMessagePayloadUpdatedProductSelections $updatedProductSelections;
}
