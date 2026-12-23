<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\DTOs\ProductDiscountValueDraft\Option3;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ProductDiscountChangeValueAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['absolute' => ProductDiscountValueAbsoluteDraft::class, 'external' => Option3::class, 'relative' => ProductDiscountValueRelativeDraft::class]), Required]
    public ProductDiscountValueAbsoluteDraft|ProductDiscountValueRelativeDraft|Option3 $value;
}
