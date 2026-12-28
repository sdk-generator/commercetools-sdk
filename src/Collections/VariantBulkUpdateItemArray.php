<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\VariantBulkUpdateItem;
use \TypedArray\TypedCollection;

final class VariantBulkUpdateItemArray extends TypedCollection
{
    protected VariantBulkUpdateItem $type;
}
