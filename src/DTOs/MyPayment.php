<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\MyPaymentTransactions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyPayment extends DTO
{
    #[Required]
    public CentPrecisionMoney $amountPlanned;

    public string $anonymousId;

    public CustomFields $custom;

    public CustomerReference $customer;

    #[Required]
    public string $id;

    #[Required]
    public PaymentMethodInfo $paymentMethodInfo;

    #[Required]
    public MyPaymentTransactions $transactions;

    #[Required]
    public int $version;
}
