<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PaymentStatusDraft extends DTO
{
    public string $interfaceCode;

    public string $interfaceText;

    public StateResourceIdentifier $state;
}
