<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Collections\Channel\Roles;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class Channel extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public Address $address;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public LocalizedString $description;

    #[Discriminator('type', ['Point' => GeoJsonPoint::class])]
    public GeoJsonPoint $geoLocation;

    #[Required]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    public LocalizedString $name;

    public ReviewRatingStatistics $reviewRatingStatistics;

    #[Required]
    public Roles $roles;
}
