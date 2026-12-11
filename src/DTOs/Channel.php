<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Channel extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'key',
        'lastModifiedAt',
        'roles',
        'version',
    ];

    public \CommercetoolsSDK\DTOs\Address $address;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    public \CommercetoolsSDK\DTOs\GeoJson $geoLocation;
    /**
     * User-defined unique identifier of the Channel.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\DTOs\Review\RatingStatistics $reviewRatingStatistics;
    /**
     * Roles of the Channel.
     */
    public \CommercetoolsSDK\Collections\Role\ChannelEnumArray $roles;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'reviewRatingStatistics' => $value instanceof \stdClass ? $this->reviewRatingStatistics = new \CommercetoolsSDK\DTOs\Review\RatingStatistics($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
