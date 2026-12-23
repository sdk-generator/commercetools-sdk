<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductSelectionSettingDraft;
use \TypedArray\TypedCollection;

final class StoreSetProductSelectionsActionProductSelections extends TypedCollection
{
    protected ProductSelectionSettingDraft $type;
}
