<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ProductDiscountChangeValueAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['absolute' => ProductDiscountValueAbsoluteDraft::class, 'external' => ProductDiscountValueExternalDraft::class, 'relative' => ProductDiscountValueRelativeDraft::class]), Required]
    public ProductDiscountValueAbsoluteDraft|ProductDiscountValueRelativeDraft|ProductDiscountValueExternalDraft $value;
}
