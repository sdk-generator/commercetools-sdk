<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Parcel;
use \TypedArray\TypedCollection;

final class ParcelArray extends TypedCollection
{
    protected Parcel $type;
}
