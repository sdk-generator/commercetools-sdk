<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ReturnItemDraft;
use \TypedArray\TypedCollection;

final class StagedOrderAddReturnInfoActionItems extends TypedCollection
{
    protected ReturnItemDraft $type;
}
