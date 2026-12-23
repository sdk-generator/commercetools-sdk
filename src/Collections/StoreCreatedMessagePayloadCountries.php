<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\StoreCountry;
use \TypedArray\TypedCollection;

final class StoreCreatedMessagePayloadCountries extends TypedCollection
{
    protected StoreCountry $type;
}
