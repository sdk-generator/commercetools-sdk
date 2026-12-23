<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartDiscountValueFixedDraftMoney;
use \CommercetoolsSDK\Enums\ApplicationMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountValueFixedDraft extends DTO
{
    #[Required]
    public string $type;

    public ApplicationMode $applicationMode;

    #[Required]
    public CartDiscountValueFixedDraftMoney $money;
}
