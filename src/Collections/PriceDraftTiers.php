<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\PriceTierDraft;
use \TypedArray\TypedCollection;

final class PriceDraftTiers extends TypedCollection
{
    protected PriceTierDraft $type;
}
