<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Suggestion;
use \TypedArray\TypedCollection;

final class SuggestionArray extends TypedCollection
{
    protected Suggestion $type;
}
