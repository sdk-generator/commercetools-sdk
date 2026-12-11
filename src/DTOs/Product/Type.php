<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class Type extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'description',
        'id',
        'lastModifiedAt',
        'name',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Attributes specified for the ProductType.
     */
    public \CommercetoolsSDK\Collections\Attribute\DefinitionArray $attributes;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    /**
     * Description of the ProductType.
     */
    public string $description;
    /**
     * User-defined unique identifier of the ProductType.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Name of the ProductType.
     */
    public string $name;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\Attribute\DefinitionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute\Definition::class)) : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
