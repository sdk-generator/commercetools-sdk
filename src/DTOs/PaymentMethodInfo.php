<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Models\DTO;

final class PaymentMethodInfo extends DTO
{
    public CustomFields $custom;

    public string $interfaceAccount;

    public string $method;

    public LocalizedString $name;

    public string $paymentInterface;

    public PaymentMethodToken $token;
}
