<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CategoryResourceIdentifier;
use \TypedArray\TypedCollection;

final class ProductDraftCategories extends TypedCollection
{
    protected CategoryResourceIdentifier $type;
}
