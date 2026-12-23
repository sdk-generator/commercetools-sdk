<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\DeliveryDraft;
use \TypedArray\TypedCollection;

final class CartAddCustomShippingMethodActionDeliveries extends TypedCollection
{
    protected DeliveryDraft $type;
}
