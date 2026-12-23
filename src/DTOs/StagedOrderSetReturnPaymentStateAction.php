<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ReturnPaymentState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetReturnPaymentStateAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ReturnPaymentState $paymentState;

    public string $returnItemId;

    public string $returnItemKey;
}
