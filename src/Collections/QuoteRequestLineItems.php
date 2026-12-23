<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\LineItem;
use \TypedArray\TypedCollection;

final class QuoteRequestLineItems extends TypedCollection
{
    protected LineItem $type;
}
