<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Whether the AssociateRole can be assigned to an Associate by a [buyer](/api/business-units-and-associates-overview#buyer).
     */
    public bool $buyerAssignable;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * User-defined unique and immutable identifier for the AssociateRole.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Name of the AssociateRole.
     */
    public string $name;
    /**
     * List of Permissions for the AssociateRole.
     */
    public \CommercetoolsSDK\Collections\PermissionEnumArray $permissions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'buyerAssignable' => is_bool($value) ? $this->buyerAssignable = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
