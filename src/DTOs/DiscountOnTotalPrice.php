<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\DiscountOnTotalPriceIncludedDiscounts;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class DiscountOnTotalPrice extends DTO
{
    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class]), Required]
    public HighPrecisionMoney|CentPrecisionMoney $discountedAmount;

    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class])]
    public HighPrecisionMoney|CentPrecisionMoney $discountedGrossAmount;

    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class])]
    public HighPrecisionMoney|CentPrecisionMoney $discountedNetAmount;

    #[Required]
    public DiscountOnTotalPriceIncludedDiscounts $includedDiscounts;
}
