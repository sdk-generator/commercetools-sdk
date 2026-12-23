<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\DeliveryDraft;
use \TypedArray\TypedCollection;

final class CustomShippingDraftDeliveries extends TypedCollection
{
    protected DeliveryDraft $type;
}
