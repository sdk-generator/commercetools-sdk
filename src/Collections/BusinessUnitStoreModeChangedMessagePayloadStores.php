<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\StoreKeyReference;
use \TypedArray\TypedCollection;

final class BusinessUnitStoreModeChangedMessagePayloadStores extends TypedCollection
{
    protected StoreKeyReference $type;
}
