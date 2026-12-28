<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\SyncInfo;
use \TypedArray\TypedCollection;

final class SyncInfoArray extends TypedCollection
{
    protected SyncInfo $type;
}
