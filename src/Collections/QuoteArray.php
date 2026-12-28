<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Quote;
use \TypedArray\TypedCollection;

final class QuoteArray extends TypedCollection
{
    protected Quote $type;
}
