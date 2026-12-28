<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomFields;
use \TypedArray\TypedCollection;

final class CustomFieldsArray extends TypedCollection
{
    protected CustomFields $type;
}
