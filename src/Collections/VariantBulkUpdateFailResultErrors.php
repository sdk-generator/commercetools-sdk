<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ErrorObject;
use \TypedArray\TypedCollection;

final class VariantBulkUpdateFailResultErrors extends TypedCollection
{
    protected ErrorObject $type;
}
