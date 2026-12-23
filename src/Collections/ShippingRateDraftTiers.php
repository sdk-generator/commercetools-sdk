<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\{CartClassificationTier, CartScoreTier, CartValueTier};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class ShippingRateDraftTiers extends TypedCollection
{
    #[Discriminator('type', ['CartClassification' => CartClassificationTier::class, 'CartScore' => CartScoreTier::class, 'CartValue' => CartValueTier::class])]
    protected CartClassificationTier|CartScoreTier|CartValueTier $type;
}
