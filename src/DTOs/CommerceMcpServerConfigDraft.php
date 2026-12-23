<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{CommerceMcpServerConfigDraftToolCustomizations, CommerceMcpServerConfigDraftTools};
use \CommercetoolsSDK\Enums\{MajorVersion, McpServerToolOutputFormatting};
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class CommerceMcpServerConfigDraft extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'CommerceMCP';

    public McpServerJsonOutputFiltering $jsonOutputFiltering;

    #[Required]
    public MajorVersion $majorVersion;

    public CommerceMcpServerConfigDraftToolCustomizations $toolCustomizations;

    public McpServerToolOutputFormatting $toolOutputFormatting;

    #[Required]
    public CommerceMcpServerConfigDraftTools $tools;
}
