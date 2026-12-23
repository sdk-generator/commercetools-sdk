<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ReturnInfoDraft;
use \TypedArray\TypedCollection;

final class OrderSetReturnInfoActionItems extends TypedCollection
{
    protected ReturnInfoDraft $type;
}
