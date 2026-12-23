<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ReturnInfoDraft;
use \TypedArray\TypedCollection;

final class StagedOrderSetReturnInfoActionItems extends TypedCollection
{
    protected ReturnInfoDraft $type;
}
