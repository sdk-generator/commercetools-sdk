<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ProductVariantDraft;
use \TypedArray\TypedCollection;

final class ProductDraftVariants extends TypedCollection
{
    protected ProductVariantDraft $type;
}
