<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\McpServerSetToolsAction;

use \CommercetoolsSDK\Enums\McpServerTool;
use \TypedArray\TypedCollection;

final class Tools extends TypedCollection
{
    protected McpServerTool $type;
}
