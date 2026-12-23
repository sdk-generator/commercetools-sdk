<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Asset;
use \TypedArray\TypedCollection;

final class VariantCreatedMessagePayloadAssets extends TypedCollection
{
    protected Asset $type;
}
