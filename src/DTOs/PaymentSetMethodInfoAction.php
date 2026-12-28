<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentSetMethodInfoAction extends DTO
{
    #[Required]
    public string $action;

    public CustomFieldsDraft $custom;

    public string $interfaceAccount;

    public string $method;

    public LocalizedString $name;

    public string $paymentInterface;

    public PaymentMethodToken $token;
}
