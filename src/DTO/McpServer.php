<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Enums\{AssociateRoleInheritanceMode, McpServerAuthenticationMode};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class McpServer extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    #[Required]
    public McpServerAuthenticationMode $authenticationMode;

    public CreatedBy $createdBy;

    public LocalizedString $description;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Discriminator('type', ['CommerceMCP' => CommerceMcpServerConfig::class]), Required]
    public CommerceMcpServerConfig $mcpServer;

    public LocalizedString $name;

    #[Required]
    public AssociateRoleInheritanceMode $state;
}
