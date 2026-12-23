<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{PaymentInterfaceInteractions, PaymentTransactions};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Payment extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class])]
    public HighPrecisionMoney|CentPrecisionMoney $amountAuthorized;

    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class])]
    public HighPrecisionMoney|CentPrecisionMoney $amountPaid;

    #[Required]
    public CentPrecisionMoney $amountPlanned;

    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class])]
    public HighPrecisionMoney|CentPrecisionMoney $amountRefunded;

    public string $anonymousId;

    public string $authorizedUntil;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public CustomerReference $customer;

    public string $externalId;

    public string $interfaceId;

    #[Required]
    public PaymentInterfaceInteractions $interfaceInteractions;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public PaymentMethodInfo $paymentMethodInfo;

    #[Required]
    public PaymentStatus $paymentStatus;

    #[Required]
    public PaymentTransactions $transactions;
}
