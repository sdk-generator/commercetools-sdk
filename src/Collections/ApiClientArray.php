<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ApiClient;
use \TypedArray\TypedCollection;

final class ApiClientArray extends TypedCollection
{
    protected ApiClient $type;
}
