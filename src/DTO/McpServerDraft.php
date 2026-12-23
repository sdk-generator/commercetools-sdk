<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Enums\{AssociateRoleInheritanceMode, McpServerAuthenticationMode};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class McpServerDraft extends DTO
{
    public McpServerAuthenticationMode $authenticationMode;

    public LocalizedString $description;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Discriminator('type', ['CommerceMCP' => CommerceMcpServerConfigDraft::class]), Required]
    public CommerceMcpServerConfigDraft $mcpServer;

    public LocalizedString $name;

    public AssociateRoleInheritanceMode $state;
}
