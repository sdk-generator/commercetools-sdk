<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\StoreKeyReference;
use \TypedArray\TypedCollection;

final class CustomerStoresSetMessagePayloadOldStores extends TypedCollection
{
    protected StoreKeyReference $type;
}
