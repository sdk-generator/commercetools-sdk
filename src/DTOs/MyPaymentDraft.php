<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyPaymentDraft extends DTO
{
    #[Required]
    public Money $amountPlanned;

    public CustomFieldsDraft $custom;

    public PaymentMethodInfoDraft $paymentMethodInfo;

    public MyTransactionDraft $transaction;
}
