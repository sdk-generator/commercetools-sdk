<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Type extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'fieldDefinitions',
        'id',
        'key',
        'lastModifiedAt',
        'name',
        'resourceTypeIds',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * Defines Custom Fields.
     */
    public \CommercetoolsSDK\Collections\Field\DefinitionArray $fieldDefinitions;
    /**
     * User-defined unique identifier of the Type.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Resources and/or data types for which the Type is defined.
     */
    public \CommercetoolsSDK\Collections\TypeIdEnumArray $resourceTypeIds;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fieldDefinitions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->fieldDefinitions = new \CommercetoolsSDK\Collections\Field\DefinitionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Field\Definition::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
