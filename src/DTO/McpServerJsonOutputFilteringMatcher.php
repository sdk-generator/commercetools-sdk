<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class McpServerJsonOutputFilteringMatcher extends DTO
{
    public Strings $fieldNameContains;

    public Strings $fieldNames;

    public Strings $fieldPaths;
}
