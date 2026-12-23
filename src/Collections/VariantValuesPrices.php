<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\PriceDraft;
use \TypedArray\TypedCollection;

final class VariantValuesPrices extends TypedCollection
{
    protected PriceDraft $type;
}
