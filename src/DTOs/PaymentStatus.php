<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentStatus extends DTO
{
    public string $interfaceCode;

    public string $interfaceText;

    public StateReference $state;
}
