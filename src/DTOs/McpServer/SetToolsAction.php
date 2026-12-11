<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

final class SetToolsAction extends \CommercetoolsSDK\DTOs\McpServer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'tools',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New list of tools to set. Replaces the existing `tools` list entirely.
     * Use `all` to enable all available tools, or specify individual tool names such as `read_products` or `create_orders`.
     */
    public \CommercetoolsSDK\Collections\ToolEnumArray $tools;
}
