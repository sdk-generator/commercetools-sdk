<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\SyncInfo;
use \TypedArray\TypedCollection;

final class OrderSyncInfo extends TypedCollection
{
    protected SyncInfo $type;
}
