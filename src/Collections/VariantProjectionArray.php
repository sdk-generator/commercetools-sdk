<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\VariantProjection;
use \TypedArray\TypedCollection;

final class VariantProjectionArray extends TypedCollection
{
    protected VariantProjection $type;
}
