<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ErrorObject;
use \TypedArray\TypedCollection;

final class AuthErrorResponseErrors extends TypedCollection
{
    protected ErrorObject $type;
}
