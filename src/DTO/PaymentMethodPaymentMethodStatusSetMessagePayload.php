<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\ApprovalRuleStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentMethodPaymentMethodStatusSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public ApprovalRuleStatus $oldStatus;

    public ApprovalRuleStatus $status;
}
