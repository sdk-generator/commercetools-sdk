<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\Enums\McpServerTool;
use \TypedArray\TypedCollection;

final class CommerceMcpServerConfigTools extends TypedCollection
{
    protected McpServerTool $type;
}
