<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ExtensionError;
use \TypedArray\TypedCollection;

final class ExtensionBadResponseErrorExtensionErrors extends TypedCollection
{
    protected ExtensionError $type;
}
