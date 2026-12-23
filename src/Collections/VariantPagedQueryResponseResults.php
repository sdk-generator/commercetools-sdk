<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\Variant;
use \TypedArray\TypedCollection;

final class VariantPagedQueryResponseResults extends TypedCollection
{
    protected Variant $type;
}
