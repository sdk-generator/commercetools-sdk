<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

/**
 * Response field-filtering rules applied to `tools/call` results on the MCP Server. Every field is optional; an empty object filters nothing.
 */
final class JsonOutputFiltering extends \SDKGenerator\Runtime\DTO
{
    public \CommercetoolsSDK\DTOs\McpServer\JsonOutputFilteringMatcher $drop;
    /**
     * Exact dotted paths kept even when they would otherwise match `redact` or `drop`.
     */
    public \TypedArray\StringArray $fieldPathsToKeep;
    public \CommercetoolsSDK\DTOs\McpServer\JsonOutputFilteringMatcher $redact;
    /**
     * Placeholder written in place of redacted values. When unset, the MCP Server applies its own default (`[REDACTED]`).
     */
    public string $redactedWith;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'drop' => $value instanceof \stdClass ? $this->drop = new \CommercetoolsSDK\DTOs\McpServer\JsonOutputFilteringMatcher($value) : parent::assignMember($name, $value),
            'fieldPathsToKeep' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->fieldPathsToKeep = $list : parent::assignMember($name, $value),
            'redact' => $value instanceof \stdClass ? $this->redact = new \CommercetoolsSDK\DTOs\McpServer\JsonOutputFilteringMatcher($value) : parent::assignMember($name, $value),
            'redactedWith' => is_string($value) ? $this->redactedWith = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
