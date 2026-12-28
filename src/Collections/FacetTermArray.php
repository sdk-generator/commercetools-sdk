<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\FacetTerm;
use \TypedArray\TypedCollection;

final class FacetTermArray extends TypedCollection
{
    protected FacetTerm $type;
}
