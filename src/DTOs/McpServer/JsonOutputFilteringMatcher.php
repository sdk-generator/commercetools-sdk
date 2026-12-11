<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

/**
 * One match group for [McpServerJsonOutputFiltering](ctp:api:type:McpServerJsonOutputFiltering). Selects fields three ways, each with a fixed case-sensitivity rule. All fields are optional.
 *
 * - `fieldPaths`: exact dotted path, for example `customer.password`. Matched case-sensitively.
 * - `fieldNames`: exact field name at any depth, for example `password`. Matched case-sensitively.
 * - `fieldNameContains`: substring of a field name at any depth, for example `secret` catching `clientSecret`. Matched case-insensitively to widen the net.
 */
final class JsonOutputFilteringMatcher extends \SDKGenerator\Runtime\DTO
{
    /**
     * Substrings to match against field names at any depth, for example `secret`. Matched case-insensitively.
     */
    public \TypedArray\StringArray $fieldNameContains;
    /**
     * Exact field names to match at any depth, for example `password`. Matched case-sensitively.
     */
    public \TypedArray\StringArray $fieldNames;
    /**
     * Exact dotted paths to match, for example `customer.password`. Matched case-sensitively.
     */
    public \TypedArray\StringArray $fieldPaths;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fieldNameContains' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->fieldNameContains = $list : parent::assignMember($name, $value),
            'fieldNames' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->fieldNames = $list : parent::assignMember($name, $value),
            'fieldPaths' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->fieldPaths = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
