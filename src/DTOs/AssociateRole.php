<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class AssociateRole extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'buyerAssignable',
        'createdAt',
        'id',
        'key',
        'lastModifiedAt',
        'permissions',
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
     * Whether the AssociateRole can be assigned to an Associate by a [buyer](/api/business-units-and-associates-overview#buyer). If false, the AssociateRole can only be assigned using the [general endpoint](/api/business-units-and-associates-apis-overview#through-the-general-endpoints).
     */
    public bool $buyerAssignable;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * User-defined unique and immutable identifier of the AssociateRole.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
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
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
