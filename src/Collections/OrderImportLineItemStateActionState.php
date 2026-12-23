<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ItemState;
use \TypedArray\TypedCollection;

final class OrderImportLineItemStateActionState extends TypedCollection
{
    protected ItemState $type;
}
