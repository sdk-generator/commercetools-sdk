<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerChangePassword extends DTO
{
    #[Required]
    public string $currentPassword;

    #[Required]
    public string $id;

    #[Required]
    public string $newPassword;

    #[Required]
    public int $version;
}
