<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\ApplicationMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountValueRelativeDraft extends DTO
{
    #[Required]
    public string $type;

    public ApplicationMode $applicationMode;

    #[Required]
    public int $permyriad;
}
