<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\McpServer;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\McpServer\TypeTool> */
final class TypeToolArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\McpServer\TypeTool::class;
}
