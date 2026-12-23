<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\Asset;
use \TypedArray\TypedCollection;

final class ProductVariantAssets extends TypedCollection
{
    protected Asset $type;
}
