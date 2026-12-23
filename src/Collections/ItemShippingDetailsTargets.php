<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ItemShippingTarget;
use \TypedArray\TypedCollection;

final class ItemShippingDetailsTargets extends TypedCollection
{
    protected ItemShippingTarget $type;
}
