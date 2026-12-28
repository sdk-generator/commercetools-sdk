<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class PaymentMethodInfoCustomFieldChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $name;

    #[Required, NullableField]
    public mixed $value;
}
