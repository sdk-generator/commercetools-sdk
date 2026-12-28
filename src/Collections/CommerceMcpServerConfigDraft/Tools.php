<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\CommerceMcpServerConfigDraft;

use \CommercetoolsSDK\Enums\McpServerTool;
use \TypedArray\TypedCollection;

final class Tools extends TypedCollection
{
    protected McpServerTool $type;
}
