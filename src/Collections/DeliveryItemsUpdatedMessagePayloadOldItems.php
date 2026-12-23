<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\DeliveryItem;
use \TypedArray\TypedCollection;

final class DeliveryItemsUpdatedMessagePayloadOldItems extends TypedCollection
{
    protected DeliveryItem $type;
}
