<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ParcelDraft;
use \TypedArray\TypedCollection;

final class StagedOrderAddDeliveryActionParcels extends TypedCollection
{
    protected ParcelDraft $type;
}
