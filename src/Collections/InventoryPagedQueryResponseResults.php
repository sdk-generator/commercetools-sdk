<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\InventoryEntry;
use \TypedArray\TypedCollection;

final class InventoryPagedQueryResponseResults extends TypedCollection
{
    protected InventoryEntry $type;
}
