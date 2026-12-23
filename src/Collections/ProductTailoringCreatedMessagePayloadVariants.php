<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ProductVariantTailoring;
use \TypedArray\TypedCollection;

final class ProductTailoringCreatedMessagePayloadVariants extends TypedCollection
{
    protected ProductVariantTailoring $type;
}
