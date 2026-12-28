<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\BaseResource;
use \TypedArray\TypedCollection;

final class BaseResourceArray extends TypedCollection
{
    protected BaseResource $type;
}
