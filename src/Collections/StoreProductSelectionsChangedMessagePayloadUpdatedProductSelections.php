<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductSelectionSetting;
use \TypedArray\TypedCollection;

final class StoreProductSelectionsChangedMessagePayloadUpdatedProductSelections extends TypedCollection
{
    protected ProductSelectionSetting $type;
}
