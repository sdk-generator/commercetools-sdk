<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Enums\PaymentMethodDraftPaymentMethodStatus;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDraft extends DTO
{
    public BusinessUnitResourceIdentifier $businessUnit;

    public CustomFieldsDraft $custom;

    public CustomerResourceIdentifier $customer;

    public bool $default;

    public string $interfaceAccount;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public string $method;

    public LocalizedString $name;

    public string $paymentInterface;

    public PaymentMethodDraftPaymentMethodStatus $paymentMethodStatus;

    public PaymentMethodToken $token;
}
