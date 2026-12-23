<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    CheckoutMessageOrderPayloadBaseDataErrors, CheckoutMessageOrderPayloadBaseDataPayments
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CheckoutMessageOrderPayloadBaseData extends DTO
{
    #[Required]
    public CartReference $cart;

    #[Required]
    public CheckoutMessageOrderPayloadBaseDataErrors $errors;

    #[Required]
    public CheckoutMessageOrderPayloadBaseDataPayments $payments;

    #[Required]
    public string $projectKey;
}
