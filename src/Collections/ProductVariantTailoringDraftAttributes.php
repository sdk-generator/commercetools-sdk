<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ProductTailoringAttribute;
use \TypedArray\TypedCollection;

final class ProductVariantTailoringDraftAttributes extends TypedCollection
{
    protected ProductTailoringAttribute $type;
}
