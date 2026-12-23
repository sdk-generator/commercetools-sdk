<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\StoreResourceIdentifier;
use \TypedArray\TypedCollection;

final class CustomerSetStoresActionStores extends TypedCollection
{
    protected StoreResourceIdentifier $type;
}
