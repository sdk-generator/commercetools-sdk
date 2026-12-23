<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\DeliveryItem;
use \TypedArray\TypedCollection;

final class ParcelItemsUpdatedMessagePayloadOldItems extends TypedCollection
{
    protected DeliveryItem $type;
}
