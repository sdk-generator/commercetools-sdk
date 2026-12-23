<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\AuthenticationMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerSetAuthenticationModeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public AuthenticationMode $authMode;

    public string $password;
}
