<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ParcelDraft;
use \TypedArray\TypedCollection;

final class OrderAddDeliveryActionParcels extends TypedCollection
{
    protected ParcelDraft $type;
}
