<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\BaseResource;
use \TypedArray\TypedCollection;

final class PagedQueryResponseResults extends TypedCollection
{
    protected BaseResource $type;
}
