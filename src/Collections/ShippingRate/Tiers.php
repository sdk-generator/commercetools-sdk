<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShippingRate;

use \CommercetoolsSDK\DTOs\{CartClassificationTier, CartScoreTier, CartValueTier};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Tiers extends TypedCollection
{
    #[Discriminator('type', ['CartClassification' => CartClassificationTier::class, 'CartScore' => CartScoreTier::class, 'CartValue' => CartValueTier::class])]
    protected CartClassificationTier|CartScoreTier|CartValueTier $type;
}
