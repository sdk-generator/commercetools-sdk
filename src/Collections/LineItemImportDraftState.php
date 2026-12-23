<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ItemState;
use \TypedArray\TypedCollection;

final class LineItemImportDraftState extends TypedCollection
{
    protected ItemState $type;
}
