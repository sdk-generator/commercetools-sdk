<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Channel;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
    ];

    public \CommercetoolsSDK\DTOs\Base\Address $address;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    public \CommercetoolsSDK\DTOs\GeoJson $geoLocation;
    /**
     * User-defined unique identifier for the Channel.
     *
     * If set to an empty value, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     *
     * If the value is used by another Channel in the Project, a [DuplicateField](ctp:api:type:DuplicateFieldError) error is returned.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Roles of the Channel.
     *
     * The Channel must have at least one role. If set to an empty array, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public \CommercetoolsSDK\Collections\Role\ChannelEnumArray $roles;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address' => $value instanceof \stdClass ? $this->address = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
