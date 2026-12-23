<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\Enums\McpServerTool;
use \TypedArray\TypedCollection;

final class CommerceMcpServerConfigDraftTools extends TypedCollection
{
    protected McpServerTool $type;
}
