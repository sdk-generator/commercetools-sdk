<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CheckoutMessagePaymentsPayloadBaseData extends DTO
{
    public CartReference $cart;

    public OrderReference $order;

    #[Required]
    public PaymentReference $payment;

    #[Required]
    public string $projectKey;

    #[Required]
    public string $transactionId;
}
