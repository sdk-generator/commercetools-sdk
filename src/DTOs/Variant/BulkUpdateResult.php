<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

/**
 * Represents the result of a single Variant update within a bulk update request.
 * Use `status` to determine whether the update succeeded or failed.
 */
class BulkUpdateResult extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'status',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'status';
    public const array DISCRIMINATOR_MAPPING = [
        'Fail' => 'CommercetoolsSDK\\DTOs\\Variant\\BulkUpdateFailResult',
        'Success' => 'CommercetoolsSDK\\DTOs\\Variant\\BulkUpdateSuccessResult',
        'VariantBulkUpdateFailResult' => 'CommercetoolsSDK\\DTOs\\Variant\\BulkUpdateFailResult',
        'VariantBulkUpdateSuccessResult' => 'CommercetoolsSDK\\DTOs\\Variant\\BulkUpdateSuccessResult',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Unique identifier of the Variant from the request. Present when the Variant was identified by `id`.
     */
    public string $id;
    /**
     * User-defined unique identifier of the Variant from the request. Present when the Variant was identified by `key`.
     */
    public string $key;
    /**
     * Indicates whether the update succeeded or failed.
     */
    public \CommercetoolsSDK\Enums\StatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\StatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
