<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\StoreResourceIdentifier;
use \TypedArray\TypedCollection;

final class DivisionDraftStores extends TypedCollection
{
    protected StoreResourceIdentifier $type;
}
