<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Hit;
use \TypedArray\TypedCollection;

final class OrderPagedSearchResponseHits extends TypedCollection
{
    protected Hit $type;
}
