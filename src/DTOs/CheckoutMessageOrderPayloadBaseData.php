<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{ErrorObjectArray, PaymentReferenceArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CheckoutMessageOrderPayloadBaseData extends DTO
{
    #[Required]
    public CartReference $cart;

    #[Required]
    public ErrorObjectArray $errors;

    #[Required]
    public PaymentReferenceArray $payments;

    #[Required]
    public string $projectKey;
}
