<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\{CentPrecisionMoney, HighPrecisionMoney};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class CartDiscountValueFixedMoney extends TypedCollection
{
    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class])]
    protected HighPrecisionMoney|CentPrecisionMoney $type;
}
