<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\PriceTier;
use \TypedArray\TypedCollection;

final class StandalonePriceTiers extends TypedCollection
{
    protected PriceTier $type;
}
