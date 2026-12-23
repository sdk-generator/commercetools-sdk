<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{PaymentDraftInterfaceInteractions, PaymentDraftTransactions};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class PaymentDraft extends DTO
{
    public Money $amountAuthorized;

    public Money $amountPaid;

    #[Required]
    public Money $amountPlanned;

    public Money $amountRefunded;

    public string $anonymousId;

    public string $authorizedUntil;

    public CustomFieldsDraft $custom;

    public CustomerResourceIdentifier $customer;

    public string $externalId;

    public string $interfaceId;

    public PaymentDraftInterfaceInteractions $interfaceInteractions;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public PaymentMethodInfoDraft $paymentMethodInfo;

    public PaymentStatusDraft $paymentStatus;

    public PaymentDraftTransactions $transactions;
}
