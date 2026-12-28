<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class McpServerJsonOutputFilteringMatcher extends DTO
{
    public Strings $fieldNameContains;

    public Strings $fieldNames;

    public Strings $fieldPaths;
}
