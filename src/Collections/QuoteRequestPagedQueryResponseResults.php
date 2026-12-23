<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\QuoteRequest;
use \TypedArray\TypedCollection;

final class QuoteRequestPagedQueryResponseResults extends TypedCollection
{
    protected QuoteRequest $type;
}
