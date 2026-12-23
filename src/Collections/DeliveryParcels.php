<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Parcel;
use \TypedArray\TypedCollection;

final class DeliveryParcels extends TypedCollection
{
    protected Parcel $type;
}
