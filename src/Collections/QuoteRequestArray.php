<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\QuoteRequest;
use \TypedArray\TypedCollection;

final class QuoteRequestArray extends TypedCollection
{
    protected QuoteRequest $type;
}
