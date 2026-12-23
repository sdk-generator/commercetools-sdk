<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomFieldEnumValue;
use \TypedArray\TypedCollection;

final class CustomFieldEnumTypeValues extends TypedCollection
{
    protected CustomFieldEnumValue $type;
}
