<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\StandalonePrice;
use \TypedArray\TypedCollection;

final class StandalonePricePagedQueryResponseResults extends TypedCollection
{
    protected StandalonePrice $type;
}
