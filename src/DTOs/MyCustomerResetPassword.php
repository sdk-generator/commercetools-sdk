<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyCustomerResetPassword extends DTO
{
    #[Required]
    public string $newPassword;

    #[Required]
    public string $tokenValue;
}
