<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Enums\PaymentMethodPaymentMethodStatus;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class PaymentMethod extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public BusinessUnitKeyReference $businessUnit;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public CustomerReference $customer;

    #[Required]
    public bool $default;

    public string $interfaceAccount;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    public string $method;

    public LocalizedString $name;

    public string $paymentInterface;

    #[Required]
    public PaymentMethodPaymentMethodStatus $paymentMethodStatus;

    public PaymentMethodToken $token;
}
