<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\PriceTier;
use \TypedArray\TypedCollection;

final class StandalonePriceTiersSetMessagePayloadTiers extends TypedCollection
{
    protected PriceTier $type;
}
