<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Asset;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
        'sources',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
        'sources' => [
            'minItems' => 1,
        ],
    ];

    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * User-defined identifier for the Asset. Must be unique per [Category](ctp:api:type:Category) or [ProductVariant](ctp:api:type:ProductVariant).
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\Collections\Asset\SourceArray $sources {
        set {
            $this->assigning('sources', $value);
            $this->sources = $value;
        }
    }
    /**
     * Keywords for categorizing and organizing Assets.
     */
    public \TypedArray\StringArray $tags;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'sources' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->sources = new \CommercetoolsSDK\Collections\Asset\SourceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Asset\Source::class)) : parent::assignMember($name, $value),
            'tags' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->tags = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
