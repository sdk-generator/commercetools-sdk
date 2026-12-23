<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Quote;
use \TypedArray\TypedCollection;

final class QuotePagedQueryResponseResults extends TypedCollection
{
    protected Quote $type;
}
