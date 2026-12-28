<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ToolCustomizationArray;
use \CommercetoolsSDK\Collections\CommerceMcpServerConfig\Tools;
use \CommercetoolsSDK\Enums\{CommerceMcpServerConfigMajorVersion, McpServerToolOutputFormatting};
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class CommerceMcpServerConfig extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'CommerceMCP';

    public McpServerJsonOutputFiltering $jsonOutputFiltering;

    #[Required]
    public CommerceMcpServerConfigMajorVersion $majorVersion;

    #[Required]
    public ToolCustomizationArray $toolCustomizations;

    public McpServerToolOutputFormatting $toolOutputFormatting;

    #[Required]
    public Tools $tools;

    #[Required]
    public string $url;
}
