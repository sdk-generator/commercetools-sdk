<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\StoreCountry;
use \TypedArray\TypedCollection;

final class StoreCountriesChangedMessageAddedCountries extends TypedCollection
{
    protected StoreCountry $type;
}
