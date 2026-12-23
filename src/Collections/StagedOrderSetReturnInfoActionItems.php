<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ReturnInfoDraft;
use \TypedArray\TypedCollection;

final class StagedOrderSetReturnInfoActionItems extends TypedCollection
{
    protected ReturnInfoDraft $type;
}
