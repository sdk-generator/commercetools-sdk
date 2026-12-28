<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Type;

use \CommercetoolsSDK\Enums\ResourceTypeId;
use \TypedArray\TypedCollection;

final class ResourceTypeIds extends TypedCollection
{
    protected ResourceTypeId $type;
}
