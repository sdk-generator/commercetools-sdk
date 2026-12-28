<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class McpServerJsonOutputFiltering extends DTO
{
    public McpServerJsonOutputFilteringMatcher $drop;

    public Strings $fieldPathsToKeep;

    public McpServerJsonOutputFilteringMatcher $redact;

    public string $redactedWith;
}
