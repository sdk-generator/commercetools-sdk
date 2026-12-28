<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomFieldEnumValue;
use \TypedArray\TypedCollection;

final class CustomFieldEnumValueArray extends TypedCollection
{
    protected CustomFieldEnumValue $type;
}
