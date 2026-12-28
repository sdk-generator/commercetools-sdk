<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductSelectionSettingArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreProductSelectionsChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public ProductSelectionSettingArray $addedProductSelections;

    public ProductSelectionSettingArray $removedProductSelections;

    public ProductSelectionSettingArray $updatedProductSelections;
}
