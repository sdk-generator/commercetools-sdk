<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ErrorObject;
use \TypedArray\TypedCollection;

final class CheckoutMessageOrderPayloadBaseDataErrors extends TypedCollection
{
    protected ErrorObject $type;
}
