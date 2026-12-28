<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ToolCustomizationArray;
use \CommercetoolsSDK\Collections\CommerceMcpServerConfigDraft\Tools;
use \CommercetoolsSDK\Enums\{CommerceMcpServerConfigMajorVersion, McpServerToolOutputFormatting};
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class CommerceMcpServerConfigDraft extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'CommerceMCP';

    public McpServerJsonOutputFiltering $jsonOutputFiltering;

    #[Required]
    public CommerceMcpServerConfigMajorVersion $majorVersion;

    public ToolCustomizationArray $toolCustomizations;

    public McpServerToolOutputFormatting $toolOutputFormatting;

    #[Required]
    public Tools $tools;
}
