<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class BulkUpdateFailResult extends \CommercetoolsSDK\DTOs\Variant\BulkUpdateResult
{
    public const array REQUIRED_FIELDS = [
        'errors',
        'status',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Errors that caused the update to fail for this Variant.
     */
    public \CommercetoolsSDK\Collections\ErrorObjectArray $errors;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \CommercetoolsSDK\Collections\ErrorObjectArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ErrorObject::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
