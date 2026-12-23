<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\McpServer;
use \TypedArray\TypedCollection;

final class McpServerPagedQueryResponseResults extends TypedCollection
{
    protected McpServer $type;
}
