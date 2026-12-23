<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\DeliveryItem;
use \TypedArray\TypedCollection;

final class StagedOrderAddParcelToDeliveryActionItems extends TypedCollection
{
    protected DeliveryItem $type;
}
