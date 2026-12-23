<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\McpServerAuthenticationMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class McpServerSetAuthenticationModeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public McpServerAuthenticationMode $authenticationMode;
}
