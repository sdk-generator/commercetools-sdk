<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Extension;
use \TypedArray\TypedCollection;

final class ExtensionArray extends TypedCollection
{
    protected Extension $type;
}
