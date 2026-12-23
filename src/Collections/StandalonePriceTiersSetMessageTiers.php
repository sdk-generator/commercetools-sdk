<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\PriceTier;
use \TypedArray\TypedCollection;

final class StandalonePriceTiersSetMessageTiers extends TypedCollection
{
    protected PriceTier $type;
}
