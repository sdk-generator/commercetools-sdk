<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Review;
use \TypedArray\TypedCollection;

final class ReviewPagedQueryResponseResults extends TypedCollection
{
    protected Review $type;
}
