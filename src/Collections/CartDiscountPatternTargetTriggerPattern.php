<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\{CountOnCustomLineItemUnits, CountOnLineItemUnits};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class CartDiscountPatternTargetTriggerPattern extends TypedCollection
{
    #[Discriminator('type', ['CountOnCustomLineItemUnits' => CountOnCustomLineItemUnits::class, 'CountOnLineItemUnits' => CountOnLineItemUnits::class])]
    protected CountOnCustomLineItemUnits|CountOnLineItemUnits $type;
}
